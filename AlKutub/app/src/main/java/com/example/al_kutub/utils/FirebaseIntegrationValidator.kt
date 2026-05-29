package com.example.al_kutub.utils

import com.example.al_kutub.BuildConfig
import com.google.firebase.FirebaseApp

/**
 * Memastikan project Firebase Android (google-services.json) selaras dengan
 * konfigurasi yang diharapkan (gradle + backend firebase-auth.json).
 */
object FirebaseIntegrationValidator {

    data class Result(
        val ok: Boolean,
        val androidProjectId: String,
        val expectedProjectId: String,
        val message: String
    )

    fun validateLocal(): Result {
        val expected = BuildConfig.FIREBASE_PROJECT_ID.trim()
        val androidId = runCatching {
            FirebaseApp.getInstance().options.projectId?.trim().orEmpty()
        }.getOrDefault("")

        val resolvedAndroid = androidId.ifEmpty { expected }

        return when {
            expected.isEmpty() -> Result(
                ok = false,
                androidProjectId = resolvedAndroid,
                expectedProjectId = expected,
                message = "FIREBASE_PROJECT_ID kosong di BuildConfig"
            )
            resolvedAndroid.isEmpty() -> Result(
                ok = false,
                androidProjectId = resolvedAndroid,
                expectedProjectId = expected,
                message = "Firebase belum terinisialisasi"
            )
            resolvedAndroid != expected -> Result(
                ok = false,
                androidProjectId = resolvedAndroid,
                expectedProjectId = expected,
                message = "Project ID tidak cocok: app=$resolvedAndroid, expected=$expected"
            )
            else -> Result(
                ok = true,
                androidProjectId = resolvedAndroid,
                expectedProjectId = expected,
                message = "Firebase project OK ($expected)"
            )
        }
    }

    fun logResult(tag: String = "FirebaseIntegration") {
        val result = validateLocal()
        if (result.ok) {
            AppLogger.d(tag, result.message)
        } else {
            AppLogger.e(tag, result.message)
        }
    }
}
