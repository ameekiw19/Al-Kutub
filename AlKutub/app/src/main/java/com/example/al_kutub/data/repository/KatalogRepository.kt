package com.example.al_kutub.data.repository

import com.example.al_kutub.api.ApiService
import com.example.al_kutub.model.KatalogResponse
import javax.inject.Inject
import javax.inject.Singleton

/**
 * Repository untuk mengelola data katalog kitab
 * Menggunakan pattern Repository untuk memisahkan logika data dari UI
 */
@Singleton
class KatalogRepository @Inject constructor(
    private val apiService: ApiService
) {

    suspend fun getKatalog(
        sortBy: String = "latest",
        sortOrder: String = "desc",
        perPage: Int = 50
    ): Result<KatalogResponse> {
        return try {
            val response = apiService.getKatalog(
                perPage = perPage,
                sortBy = sortBy,
                sortOrder = sortOrder
            )
            val body = response.body()
            if (response.isSuccessful && body != null) {
                Result.success(body)
            } else {
                Result.failure(Exception("Failed to get katalog: ${response.message()}"))
            }
        } catch (e: Exception) {
            Result.failure(e)
        }
    }

    suspend fun filterKatalog(
        kategori: String? = null,
        bahasa: String? = null,
        search: String? = null,
        sortBy: String = "latest",
        sortOrder: String = "desc",
        perPage: Int = 50
    ): Result<KatalogResponse> {
        return try {
            val response = apiService.filterKatalog(
                kategori = kategori,
                bahasa = bahasa,
                search = search,
                sortBy = sortBy,
                sortOrder = sortOrder,
                perPage = perPage
            )
            val body = response.body()
            if (response.isSuccessful && body != null) {
                Result.success(body)
            } else {
                Result.failure(Exception("Failed to filter katalog: ${response.message()}"))
            }
        } catch (e: Exception) {
            Result.failure(e)
        }
    }
}
