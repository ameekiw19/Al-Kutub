package com.example.al_kutub.model

import com.google.gson.annotations.SerializedName

data class MutiaraHikmah(
    @SerializedName("id")
    val id: Int,
    @SerializedName("quote")
    val quote: String,
    @SerializedName("author")
    val author: String
)
