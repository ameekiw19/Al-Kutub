package com.example.al_kutub.data.repository

import com.example.al_kutub.api.ApiService
import com.example.al_kutub.model.Article
import javax.inject.Inject
import javax.inject.Singleton

@Singleton
class ArticleRepository @Inject constructor(
    private val apiService: ApiService
) {
    suspend fun getArticles(kategori: String? = null, search: String? = null): Result<List<Article>> {
        return try {
            val response = apiService.getArticles(kategori, search)
            if (response.isSuccessful) {
                val body = response.body()
                if (body != null && body.success) {
                    Result.success(body.data ?: emptyList())
                } else {
                    Result.failure(Exception(body?.message ?: "Gagal mengambil daftar artikel"))
                }
            } else {
                Result.failure(Exception("Server returned error code ${response.code()}"))
            }
        } catch (e: Exception) {
            Result.failure(e)
        }
    }

    suspend fun getArticleDetail(idOrSlug: String): Result<Article> {
        return try {
            val response = apiService.getArticleDetail(idOrSlug)
            if (response.isSuccessful) {
                val body = response.body()
                if (body != null && body.success && body.data != null) {
                    Result.success(body.data)
                } else {
                    Result.failure(Exception(body?.message ?: "Gagal mengambil detail artikel"))
                }
            } else {
                Result.failure(Exception("Server returned error code ${response.code()}"))
            }
        } catch (e: Exception) {
            Result.failure(e)
        }
    }
}
