package com.example.al_kutub.utils

import com.example.al_kutub.BuildConfig
import kotlinx.coroutines.Dispatchers
import kotlinx.coroutines.withContext
import javax.inject.Inject
import javax.inject.Singleton

/**
 * Manual FCM test helper — debug builds only.
 * Production sends notifications via Laravel FcmService (HTTP v1 + service account).
 */
@Singleton
class FcmTestHelper @Inject constructor() {

    private val tag = "FcmTestHelper"

    suspend fun sendTestNotification(
        fcmToken: String,
        title: String = "Kitab Baru Test",
        message: String = "Ini adalah notifikasi test dari Al-Kutub",
        kitabId: String = "1"
    ): Boolean {
        if (!BuildConfig.DEBUG) return false

        return withContext(Dispatchers.IO) {
            AppLogger.w(
                tag,
                "Legacy FCM send disabled. Use Firebase Console or Laravel API for test notifications."
            )
            false
        }
    }

    fun logFcmToken(token: String) {
        if (!BuildConfig.DEBUG) return
        AppLogger.d(tag, "FCM token updated (length=${token.length})")
    }
}
