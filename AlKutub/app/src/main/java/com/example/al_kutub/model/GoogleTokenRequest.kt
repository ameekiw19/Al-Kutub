package com.example.al_kutub.model

import com.google.gson.annotations.SerializedName

data class GoogleTokenRequest(
    @SerializedName("id_token")
    val idToken: String
)
