package com.example.al_kutub.utils

import android.content.Context
import android.content.SharedPreferences
import com.example.al_kutub.api.ApiConfig
import com.example.al_kutub.model.FcmTokenRemoveRequest
import com.example.al_kutub.model.FcmTokenRequest
import com.google.firebase.messaging.FirebaseMessaging
import dagger.hilt.android.qualifiers.ApplicationContext
import kotlinx.coroutines.CoroutineScope
import kotlinx.coroutines.Dispatchers
import kotlinx.coroutines.delay
import kotlinx.coroutines.launch
import kotlinx.coroutines.tasks.await
import java.net.SocketException
import java.net.SocketTimeoutException
import javax.inject.Inject
import javax.inject.Singleton

@Singleton
class FcmTokenManager @Inject constructor(
    @ApplicationContext private val context: Context,
    private val sharedPreferences: SharedPreferences,
    private val sessionManager: SessionManager
) {

    companion object {
        private const val FCM_TOKEN_KEY = "FCM_TOKEN"
        private const val TOKEN_SENT_KEY = "FCM_TOKEN_SENT"
        private const val TAG = "FcmTokenManager"
    }

    fun saveAndSendToken(token: String) {
        sharedPreferences.edit()
            .putString(FCM_TOKEN_KEY, token)
            .apply()

        CoroutineScope(Dispatchers.IO).launch {
            sendTokenToServer(token)
        }
    }

    private suspend fun sendTokenToServer(token: String) {
        val maxRetries = 3
        var retryCount = 0

        while (retryCount < maxRetries) {
            try {
                val userToken = sessionManager.getToken()
                if (userToken == null) {
                    AppLogger.w(TAG, "User not logged in, skipping token sync")
                    return
                }

                val apiService = ApiConfig.getApiService(sessionManager)
                val request = FcmTokenRequest(
                    deviceToken = token,
                    deviceType = "android",
                    appVersion = getAppVersion()
                )

                AppLogger.d(TAG, "Syncing FCM token (length=${token.length})")

                val response = apiService.saveFcmToken(
                    authorization = "Bearer $userToken",
                    request = request
                )

                if (response.isSuccessful) {
                    val responseBody = response.body()
                    if (responseBody?.success == true) {
                        sharedPreferences.edit()
                            .putBoolean(TOKEN_SENT_KEY, true)
                            .apply()
                    }
                    AppLogger.d(TAG, "FCM token synced to server")
                    return
                } else {
                    AppLogger.e(TAG, "Failed to sync FCM token: HTTP ${response.code()}")
                }
            } catch (e: Exception) {
                AppLogger.e(TAG, "FCM token sync attempt ${retryCount + 1}/$maxRetries failed", e)

                if (e is SocketTimeoutException || e is SocketException) {
                    retryCount++
                    if (retryCount < maxRetries) {
                        val delayMs = 1000L * (1 shl (retryCount - 1))
                        AppLogger.d(TAG, "Retrying in ${delayMs}ms...")
                        delay(delayMs)
                        continue
                    }
                } else {
                    break
                }
            }
        }

        if (retryCount >= maxRetries) {
            AppLogger.e(TAG, "FCM token sync failed after $maxRetries attempts")
        }
    }

    fun getStoredToken(): String? {
        return sharedPreferences.getString(FCM_TOKEN_KEY, null)
    }

    fun isTokenSent(): Boolean {
        return sharedPreferences.getBoolean(TOKEN_SENT_KEY, false)
    }

    fun resetTokenSentStatus() {
        sharedPreferences.edit()
            .remove(TOKEN_SENT_KEY)
            .apply()
    }

    fun fetchAndSyncToken() {
        CoroutineScope(Dispatchers.IO).launch {
            try {
                AppLogger.d(TAG, "Fetching FCM token for sync")
                val token = FirebaseMessaging.getInstance().token.await()
                saveAndSendToken(token)
            } catch (e: Exception) {
                AppLogger.e(TAG, "Failed to fetch FCM token", e)
            }
        }
    }

    /**
     * Hapus token di server (masih harus login). Dipanggil sebelum clear session.
     */
    suspend fun removeTokenFromServer(): Boolean {
        val deviceToken = getStoredToken() ?: return true
        val userToken = sessionManager.getToken() ?: return true

        return try {
            val apiService = ApiConfig.getApiService(sessionManager)
            val response = apiService.removeFcmToken(
                authorization = "Bearer $userToken",
                request = FcmTokenRemoveRequest(deviceToken = deviceToken)
            )
            if (response.isSuccessful) {
                AppLogger.d(TAG, "FCM token removed from server")
                true
            } else {
                AppLogger.e(TAG, "Failed to remove FCM token: HTTP ${response.code()}")
                false
            }
        } catch (e: Exception) {
            AppLogger.e(TAG, "Error removing FCM token from server", e)
            false
        } finally {
            resetTokenSentStatus()
        }
    }

    fun clearLocalFcmToken() {
        sharedPreferences.edit()
            .remove(FCM_TOKEN_KEY)
            .remove(TOKEN_SENT_KEY)
            .apply()
    }

    /** Logout: unregister dari server lalu bersihkan penyimpanan lokal. */
    suspend fun logoutCleanup() {
        removeTokenFromServer()
        clearLocalFcmToken()
    }

    private fun getAppVersion(): String {
        return try {
            val packageInfo = context.packageManager.getPackageInfo(context.packageName, 0)
            packageInfo.versionName ?: "1.0"
        } catch (e: Exception) {
            "1.0"
        }
    }
}
