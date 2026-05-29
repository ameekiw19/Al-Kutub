package com.example.al_kutub.model

import com.google.gson.annotations.SerializedName

data class Article(
    @SerializedName("id") val id: Int,
    @SerializedName("title") val title: String,
    @SerializedName("slug") val slug: String,
    @SerializedName("content") val content: String,
    @SerializedName("excerpt") val excerpt: String?,
    @SerializedName("kategori") val kategori: String,
    @SerializedName("thumbnail") val thumbnail: String?,
    @SerializedName("views") val views: Int,
    @SerializedName("kitab_id") val kitabId: Int?,
    @SerializedName("referensi_halaman") val referensiHalaman: Int?,
    @SerializedName("created_at") val createdAt: String,
    @SerializedName("updated_at") val updatedAt: String,
    @SerializedName("author") val author: Author?,
    @SerializedName("kitab") val kitab: Kitab?,
    @SerializedName("custom_author") val customAuthor: String?
)

data class Author(
    @SerializedName("id") val id: Int,
    @SerializedName("username") val username: String,
    @SerializedName("pendidikan_terakhir") val pendidikanTerakhir: String?,
    @SerializedName("biografi_singkat") val biografiSingkat: String?,
    @SerializedName("profile_picture") val profilePicture: String?
)
