package com.example.al_kutub.utils

import com.example.al_kutub.api.ApiConfig
import com.example.al_kutub.model.FcmIntegrationStatusResponse
import kotlinx.coroutines.Dispatchers
import kotlinx.coroutines.withContext
import javax.inject.Inject
import javax.inject.Singleton

@Singleton
class FcmIntegrationChecker @Inject constructor(
    private val sessionManager: SessionManager
) {

    suspend fun fetchServerStatus(): FcmIntegrationStatusResponse? = withContext(Dispatchers.IO) {
        val token = sessionManager.getToken() ?: return@withContext null
        return@withContext try {
            val api = ApiConfig.getApiService(sessionManager)
            val response = api.getFcmIntegrationStatus("Bearer $token")
            if (response.isSuccessful) response.body() else null
        } catch (e: Exception) {
            AppLogger.e("FcmIntegrationChecker", "Gagal memuat status FCM server", e)
            null
        }
    }

    suspend fun verifyEndToEnd(): Boolean {
        val local = FirebaseIntegrationValidator.validateLocal()
        if (!local.ok) return false

        val server = fetchServerStatus() ?: return false
        if (!server.success) return false

        val data = server.data ?: return false
        if (!data.fcmReady) return false

        val serverProject = data.firebaseProjectId?.trim().orEmpty()
        if (serverProject.isNotEmpty() && serverProject != local.expectedProjectId) {
            AppLogger.e(
                "FcmIntegrationChecker",
                "Server Firebase project ($serverProject) != Android (${local.expectedProjectId})"
            )
            return false
        }

        AppLogger.d(
            "FcmIntegrationChecker",
            "FCM integration OK — APP_URL=${data.appUrl}, tokens=${data.activeTokenCount}"
        )
        return true
    }
}
