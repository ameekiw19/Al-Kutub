package com.example.al_kutub.model

import com.google.gson.annotations.SerializedName

data class Discussion(
    @SerializedName("id_discussion")
    val id: Int,
    @SerializedName("id_kitab")
    val idKitab: Int,
    @SerializedName("user_id")
    val userId: Int,
    val title: String,
    val content: String,
    @SerializedName("is_pinned")
    val isPinned: Boolean,
    @SerializedName("created_at")
    val createdAt: String,
    @SerializedName("replies_count")
    val repliesCount: Int = 0,
    @SerializedName("participants_count")
    val participantsCount: Int = 0,
    val user: SimpleUser? = null
)

data class DiscussionReply(
    @SerializedName("id_reply")
    val id: Int,
    @SerializedName("id_discussion")
    val idDiscussion: Int,
    @SerializedName("user_id")
    val userId: Int,
    val content: String,
    @SerializedName("created_at")
    val createdAt: String,
    val user: SimpleUser? = null
)

data class SimpleUser(
    val id: Int,
    val username: String,
    @SerializedName("profile_picture")
    val profilePicture: String?
)

data class DiscussionResponse(
    val success: Boolean,
    val data: List<Discussion>
)

data class DiscussionDetailData(
    val discussion: Discussion,
    val replies: List<DiscussionReply>
)

data class DiscussionDetailResponse(
    val success: Boolean,
    val data: DiscussionDetailData
)

data class CreateDiscussionRequest(
    @SerializedName("id_kitab")
    val idKitab: Int,
    val title: String,
    val content: String
)

data class CreateDiscussionResponse(
    val success: Boolean,
    val message: String,
    val data: Discussion
)

data class ReplyDiscussionRequest(
    val content: String
)

data class ReplyDiscussionResponse(
    val success: Boolean,
    val message: String,
    val data: DiscussionReply
)
