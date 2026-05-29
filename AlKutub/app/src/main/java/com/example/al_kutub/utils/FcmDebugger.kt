package com.example.al_kutub.utils

import com.example.al_kutub.BuildConfig
import com.google.firebase.messaging.FirebaseMessaging
import kotlinx.coroutines.CoroutineScope
import kotlinx.coroutines.Dispatchers
import kotlinx.coroutines.launch
import kotlinx.coroutines.tasks.await
import javax.inject.Inject
import javax.inject.Singleton

@Singleton
class FcmDebugger @Inject constructor() {

    private val tag = "FcmDebugger"

    /**
     * Debug FCM initialization (debug builds only).
     * Never logs full FCM tokens in any build.
     */
    fun debugFcmInitialization() {
        if (!BuildConfig.DEBUG) return

        CoroutineScope(Dispatchers.IO).launch {
            try {
                AppLogger.d(tag, "Starting FCM initialization...")
                val token = FirebaseMessaging.getInstance().token.await()
                AppLogger.d(tag, "FCM token obtained (length=${token.length})")
            } catch (e: Exception) {
                AppLogger.e(tag, "FCM initialization failed: ${e.message}", e)
            }
        }
    }

    /**
     * Check Firebase configuration (debug builds only).
     */
    fun checkFirebaseConfig() {
        if (!BuildConfig.DEBUG) return

        try {
            val app = com.google.firebase.FirebaseApp.getInstance()
            AppLogger.d(tag, "Firebase app: ${app.name}")
            val projectId = app.options.projectId
            if (projectId != null) {
                AppLogger.d(tag, "Project ID configured")
            } else {
                AppLogger.w(tag, "Project ID is null")
            }
        } catch (e: Exception) {
            AppLogger.e(tag, "Firebase configuration check failed", e)
        }
    }
}
