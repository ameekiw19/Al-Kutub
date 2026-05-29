package com.example.al_kutub.utils

import android.util.Log
import com.example.al_kutub.BuildConfig

/**
 * Debug-only logging wrapper. In release builds, verbose logs are stripped
 * to avoid leaking tokens/PII and to reduce logcat overhead.
 */
object AppLogger {
    fun d(tag: String, message: String) {
        if (BuildConfig.DEBUG) Log.d(tag, message)
    }

    fun w(tag: String, message: String) {
        if (BuildConfig.DEBUG) Log.w(tag, message)
    }

    fun w(tag: String, message: String, throwable: Throwable?) {
        if (BuildConfig.DEBUG) Log.w(tag, message, throwable)
    }

    fun i(tag: String, message: String) {
        if (BuildConfig.DEBUG) Log.i(tag, message)
    }

    /** Errors are always logged (no sensitive payloads). */
    fun e(tag: String, message: String) {
        Log.e(tag, message)
    }

    fun e(tag: String, message: String, throwable: Throwable?) {
        Log.e(tag, message, throwable)
    }
}
