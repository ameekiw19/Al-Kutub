package com.example.al_kutub.api

import android.content.Context
import android.net.Uri
import com.example.al_kutub.BuildConfig
import com.example.al_kutub.data.remote.NotificationApiService
import okhttp3.OkHttpClient
import okhttp3.logging.HttpLoggingInterceptor
import retrofit2.Retrofit
import retrofit2.converter.gson.GsonConverterFactory
import java.net.URI
import java.util.concurrent.TimeUnit

object ApiConfig {
    private val BASE_URL: String = ensureTrailingSlash(BuildConfig.BASE_API_URL)
    private val BASE_WEB_URL: String = ensureTrailingSlash(BuildConfig.BASE_WEB_URL)

    fun getKitabShareUrl(kitabId: Int): String = "${BASE_WEB_URL}kitab/view/$kitabId"

    fun getWebAssetUrl(path: String?): String {
        if (path.isNullOrBlank()) return ""
        val normalizedPath = path.trim().replace("\\", "/")

        if (normalizedPath.startsWith("http", ignoreCase = true)) {
            return rewriteLocalAbsoluteUrl(normalizedPath)
        }

        val cleanPath = normalizedPath
            .removePrefix("./")
            .removePrefix("/")
            .removePrefix("public/")

        if (cleanPath.isBlank()) return ""

        val encodedPath = encodePath(cleanPath)
        return "${BASE_WEB_URL}$encodedPath"
    }

    fun getImageUrl(path: String?): String = getWebAssetUrl(path)

    fun getCoverUrl(path: String?): String {
        if (path.isNullOrBlank()) return ""
        val normalizedPath = path.trim().replace("\\", "/")

        if (normalizedPath.startsWith("http", ignoreCase = true)) {
            return rewriteLocalAbsoluteUrl(normalizedPath)
        }

        val cleanPath = normalizedPath
            .removePrefix("./")
            .removePrefix("/")
            .removePrefix("public/")

        // If path only contained prefixes or is invalid, return empty
        if (cleanPath.isBlank()) return ""

        val encodedPath = encodePath(cleanPath)

        return when {
            cleanPath.startsWith("cover/") -> "${BASE_WEB_URL}$encodedPath"
            cleanPath.startsWith("storage/") -> "${BASE_WEB_URL}$encodedPath"
            cleanPath.contains("/") -> getWebAssetUrl(cleanPath)
            else -> "${BASE_WEB_URL}cover/${Uri.encode(cleanPath)}"
        }
    }

    private fun rewriteLocalAbsoluteUrl(url: String): String {
        return try {
            val uri = URI(url)
            val host = uri.host?.lowercase().orEmpty()
            val encodedPath = encodePath(uri.path.orEmpty().removePrefix("/"))
            if (host == "localhost" || host == "127.0.0.1" || host == "::1") {
                "${BASE_WEB_URL}$encodedPath"
            } else {
                URI(
                    uri.scheme,
                    uri.userInfo,
                    uri.host,
                    uri.port,
                    "/$encodedPath",
                    uri.query,
                    uri.fragment
                ).toASCIIString()
            }
        } catch (_: Exception) {
            url
        }
    }

    private fun encodePath(path: String): String {
        if (path.isBlank()) return path
        return path
            .split("/")
            .filter { it.isNotEmpty() }
            .joinToString("/") { segment -> Uri.encode(segment) }
    }

    private fun createClient(context: Context? = null): OkHttpClient {
        val loggingInterceptor = HttpLoggingInterceptor().apply {
            level = if (BuildConfig.DEBUG) {
                HttpLoggingInterceptor.Level.BODY
            } else {
                HttpLoggingInterceptor.Level.NONE
            }
        }

        val builder = OkHttpClient.Builder()
            .addInterceptor(loggingInterceptor)
            
        if (context != null) {
            builder.addInterceptor(AuthInterceptor(context))
        }

        return builder
            .connectTimeout(30, TimeUnit.SECONDS)
            .readTimeout(30, TimeUnit.SECONDS)
            .writeTimeout(30, TimeUnit.SECONDS)
            .retryOnConnectionFailure(true)
            .build()
    }

    private fun createRetrofit(context: Context? = null): Retrofit {
        return Retrofit.Builder()
            .baseUrl(BASE_URL)
            .addConverterFactory(GsonConverterFactory.create())
            .client(createClient(context))
            .build()
    }

    fun getApiService(context: Context? = null): ApiService {
        return createRetrofit(context).create(ApiService::class.java)
    }

    // Backward-compatible overload for older call sites that still pass SessionManager.
    fun getApiService(
        @Suppress("UNUSED_PARAMETER") sessionManager: com.example.al_kutub.utils.SessionManager,
        context: Context? = null
    ): ApiService = getApiService(context)
    
    fun getNotificationApiService(context: Context? = null): NotificationApiService {
        return createRetrofit(context).create(NotificationApiService::class.java)
    }

    // Backward-compatible overload for older call sites that still pass SessionManager.
    fun getNotificationApiService(
        @Suppress("UNUSED_PARAMETER") sessionManager: com.example.al_kutub.utils.SessionManager,
        context: Context? = null
    ): NotificationApiService = getNotificationApiService(context)

    private fun ensureTrailingSlash(url: String): String {
        return if (url.endsWith("/")) url else "$url/"
    }
}
