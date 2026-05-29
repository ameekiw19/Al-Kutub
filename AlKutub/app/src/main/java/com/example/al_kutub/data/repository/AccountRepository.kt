package com.example.al_kutub.repository

import android.content.Context
import android.net.Uri
import android.provider.OpenableColumns
import com.example.al_kutub.api.ApiService
import com.example.al_kutub.model.AccountCommentsResponse
import com.example.al_kutub.model.AccountHistoryResponse
import com.example.al_kutub.model.AccountResponse
import com.example.al_kutub.model.AccountBookmarksResponse
import com.example.al_kutub.model.LogoutResponse
import com.example.al_kutub.model.UpdateProfileResponse
import com.example.al_kutub.utils.SessionManager
import dagger.hilt.android.qualifiers.ApplicationContext
import kotlinx.coroutines.Dispatchers
import kotlinx.coroutines.withContext
import okhttp3.MediaType.Companion.toMediaType
import okhttp3.MediaType.Companion.toMediaTypeOrNull
import okhttp3.MultipartBody
import okhttp3.RequestBody.Companion.toRequestBody
import retrofit2.Response
import javax.inject.Inject
import javax.inject.Singleton

@Singleton
class AccountRepository @Inject constructor(
    private val apiService: ApiService,
    private val sessionManager: SessionManager,
    @ApplicationContext private val appContext: Context
) {
    private fun getAuthToken(): String {
        val token = sessionManager.getToken()
        return if (!token.isNullOrBlank()) {
            "Bearer $token"
        } else {
            ""
        }
    }

    private fun plainBody(value: String) =
        value.toRequestBody("text/plain; charset=utf-8".toMediaType())

    /**
     * Get account data (profile + statistik + 5 aktivitas terbaru)
     */
    suspend fun getAccount(): Response<AccountResponse> {
        return apiService.getAccount(getAuthToken())
    }

    /**
     * Update profile (multipart: foto profil & hapus foto)
     */
    suspend fun updateProfile(
        username: String,
        email: String,
        deskripsi: String?,
        password: String?,
        passwordConfirmation: String?,
        profilePictureUri: Uri?,
        removeProfilePicture: Boolean
    ): Response<UpdateProfileResponse> = withContext(Dispatchers.IO) {
        val pwd = password?.takeIf { it.isNotBlank() }
        val pwdConf = passwordConfirmation?.takeIf { it.isNotBlank() }
        val picturePart = profilePictureUri?.let { buildProfilePicturePart(it) }
        val removePart = if (removeProfilePicture) plainBody("1") else null

        apiService.updateProfile(
            authorization = getAuthToken(),
            username = plainBody(username),
            email = plainBody(email),
            deskripsi = plainBody(deskripsi ?: ""),
            password = pwd?.let { plainBody(it) },
            passwordConfirmation = pwdConf?.let { plainBody(it) },
            profilePicture = picturePart,
            removeProfilePicture = removePart
        )
    }

    private fun buildProfilePicturePart(uri: Uri): MultipartBody.Part? {
        val resolver = appContext.contentResolver
        val mime = resolver.getType(uri) ?: "image/jpeg"
        val bytes = resolver.openInputStream(uri)?.use { it.readBytes() } ?: return null
        if (bytes.isEmpty()) return null
        val body = bytes.toRequestBody(mime.toMediaTypeOrNull())
        val fileName = queryDisplayName(uri) ?: "photo.jpg"
        return MultipartBody.Part.createFormData("profile_picture", fileName, body)
    }

    private fun queryDisplayName(uri: Uri): String? {
        if (uri.scheme == "content") {
            appContext.contentResolver.query(
                uri,
                arrayOf(OpenableColumns.DISPLAY_NAME),
                null,
                null,
                null
            )?.use { c ->
                if (c.moveToFirst()) {
                    val i = c.getColumnIndex(OpenableColumns.DISPLAY_NAME)
                    if (i >= 0) return c.getString(i)
                }
            }
        }
        return uri.lastPathSegment
    }

    /**
     * Get semua riwayat baca
     */
    suspend fun getAccountHistory(): Response<AccountHistoryResponse> {
        return apiService.getAccountHistory(getAuthToken())
    }

    /**
     * Get semua bookmark
     */
    suspend fun getAccountBookmarks(): Response<AccountBookmarksResponse> {
        return apiService.getAccountBookmarks(getAuthToken())
    }

    /**
     * Get semua komentar user
     */
    suspend fun getAccountComments(): Response<AccountCommentsResponse> {
        return apiService.getAccountComments(getAuthToken())
    }

    /**
     * Logout user
     */
    suspend fun logout(): Response<LogoutResponse> {
        return apiService.accountLogout(getAuthToken())
    }
}
