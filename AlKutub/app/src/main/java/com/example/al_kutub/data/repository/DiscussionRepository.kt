package com.example.al_kutub.data.repository

import com.example.al_kutub.api.ApiService
import com.example.al_kutub.utils.SessionManager
import com.example.al_kutub.model.*
import javax.inject.Inject
import javax.inject.Singleton

@Singleton
class DiscussionRepository @Inject constructor(
    private val apiService: ApiService,
    private val sessionManager: SessionManager
) {
    suspend fun getDiscussions(idKitab: Int): Result<List<Discussion>> {
        return try {
            val response = apiService.getDiscussions(idKitab)
            val body = response.body()
            if (response.isSuccessful && body != null) {
                Result.success(body.data)
            } else {
                Result.failure(Exception("Gagal mengambil daftar diskusi"))
            }
        } catch (e: Exception) {
            Result.failure(e)
        }
    }

    suspend fun getDiscussionDetail(idDiscussion: Int): Result<DiscussionDetailData> {
        return try {
            val response = apiService.getDiscussionDetail(idDiscussion)
            val body = response.body()
            if (response.isSuccessful && body != null) {
                Result.success(body.data)
            } else {
                Result.failure(Exception("Gagal mengambil detail diskusi"))
            }
        } catch (e: Exception) {
            Result.failure(e)
        }
    }

    suspend fun createDiscussion(idKitab: Int, title: String, content: String): Result<Discussion> {
        return try {
            val token = sessionManager.getToken()
            val response = apiService.createDiscussion(
                authorization = "Bearer $token",
                request = CreateDiscussionRequest(idKitab, title, content)
            )
            val body = response.body()
            if (response.isSuccessful && body != null) {
                Result.success(body.data)
            } else {
                Result.failure(Exception("Gagal membuat topik diskusi"))
            }
        } catch (e: Exception) {
            Result.failure(e)
        }
    }

    suspend fun replyDiscussion(idDiscussion: Int, content: String): Result<DiscussionReply> {
        return try {
            val token = sessionManager.getToken()
            val response = apiService.replyDiscussion(
                authorization = "Bearer $token",
                idDiscussion = idDiscussion,
                request = ReplyDiscussionRequest(content)
            )
            val body = response.body()
            if (response.isSuccessful && body != null) {
                Result.success(body.data)
            } else {
                Result.failure(Exception("Gagal membalas diskusi"))
            }
        } catch (e: Exception) {
            Result.failure(e)
        }
    }
}
