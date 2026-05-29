package com.example.al_kutub.utils

import android.content.Context
import android.content.SharedPreferences
import androidx.appcompat.app.AppCompatDelegate
import androidx.compose.runtime.Composable
import androidx.compose.runtime.remember
import androidx.compose.ui.platform.LocalContext
import dagger.hilt.android.qualifiers.ApplicationContext
import kotlinx.coroutines.flow.Flow
import kotlinx.coroutines.flow.flowOf
import javax.inject.Inject
import javax.inject.Singleton

/**
 * ThemeMode — forced to LIGHT only (dark mode feature removed).
 */
enum class ThemeMode(val value: String) {
    LIGHT("light");

    companion object {
        fun fromString(value: String): ThemeMode = LIGHT
    }
}

@Singleton
class ThemeManager @Inject constructor(
    @ApplicationContext private val context: Context
) {
    /**
     * Flow that always emits LIGHT theme
     */
    val themeMode: Flow<ThemeMode> = flowOf(ThemeMode.LIGHT)

    /**
     * Always returns LIGHT
     */
    fun getSavedTheme(): ThemeMode = ThemeMode.LIGHT

    /**
     * Apply theme — always light mode
     */
    fun applyTheme(theme: ThemeMode) {
        AppCompatDelegate.setDefaultNightMode(AppCompatDelegate.MODE_NIGHT_NO)
    }

    /**
     * Always false — dark mode removed
     */
    fun isDarkMode(): Boolean = false

    /**
     * Always returns LIGHT
     */
    fun getCurrentTheme(): ThemeMode = ThemeMode.LIGHT

    /**
     * No-op — dark mode toggle removed
     */
    suspend fun toggleTheme() {
        // Dark mode feature removed — no action needed
    }

    /**
     * No-op — always light
     */
    suspend fun saveTheme(theme: ThemeMode) {
        // Dark mode feature removed — no action needed
    }
}

/**
 * Composable to get current theme
 */
@Composable
fun rememberThemeManager(): ThemeManager {
    val context = LocalContext.current
    return remember { ThemeManager(context) }
}

