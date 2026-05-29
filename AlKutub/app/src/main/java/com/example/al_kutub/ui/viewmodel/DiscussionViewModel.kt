package com.example.al_kutub.ui.viewmodel

import androidx.lifecycle.ViewModel
import androidx.lifecycle.viewModelScope
import com.example.al_kutub.data.repository.DiscussionRepository
import com.example.al_kutub.model.Discussion
import com.example.al_kutub.model.DiscussionReply
import dagger.hilt.android.lifecycle.HiltViewModel
import kotlinx.coroutines.flow.MutableStateFlow
import kotlinx.coroutines.flow.StateFlow
import kotlinx.coroutines.flow.asStateFlow
import kotlinx.coroutines.launch
import javax.inject.Inject

sealed class DiscussionUiState {
    object Idle : DiscussionUiState()
    object Loading : DiscussionUiState()
    data class Success(val discussions: List<Discussion>) : DiscussionUiState()
    data class Error(val message: String) : DiscussionUiState()
}

sealed class DiscussionDetailUiState {
    object Loading : DiscussionDetailUiState()
    data class Success(val discussion: Discussion, val replies: List<DiscussionReply>) : DiscussionDetailUiState()
    data class Error(val message: String) : DiscussionDetailUiState()
}

@HiltViewModel
class DiscussionViewModel @Inject constructor(
    private val repository: DiscussionRepository
) : ViewModel() {

    private val _uiState = MutableStateFlow<DiscussionUiState>(DiscussionUiState.Idle)
    val uiState: StateFlow<DiscussionUiState> = _uiState.asStateFlow()

    private val _detailUiState = MutableStateFlow<DiscussionDetailUiState>(DiscussionDetailUiState.Loading)
    val detailUiState: StateFlow<DiscussionDetailUiState> = _detailUiState.asStateFlow()

    private val _isSubmitting = MutableStateFlow(false)
    val isSubmitting: StateFlow<Boolean> = _isSubmitting.asStateFlow()

    private val _toastMessage = MutableStateFlow<String?>(null)
    val toastMessage: StateFlow<String?> = _toastMessage.asStateFlow()

    fun loadDiscussions(idKitab: Int) {
        _uiState.value = DiscussionUiState.Loading
        viewModelScope.launch {
            repository.getDiscussions(idKitab).onSuccess {
                _uiState.value = DiscussionUiState.Success(it)
            }.onFailure {
                _uiState.value = DiscussionUiState.Error(it.message ?: "Terjadi kesalahan")
            }
        }
    }

    fun loadDiscussionDetail(idDiscussion: Int) {
        _detailUiState.value = DiscussionDetailUiState.Loading
        viewModelScope.launch {
            repository.getDiscussionDetail(idDiscussion).onSuccess {
                _detailUiState.value = DiscussionDetailUiState.Success(it.discussion, it.replies)
            }.onFailure {
                _detailUiState.value = DiscussionDetailUiState.Error(it.message ?: "Terjadi kesalahan")
            }
        }
    }

    fun createTopic(idKitab: Int, title: String, content: String, onCharts: () -> Unit) {
        if (title.isBlank() || content.isBlank()) {
            _toastMessage.value = "Judul dan isi tidak boleh kosong"
            return
        }

        _isSubmitting.value = true
        viewModelScope.launch {
            repository.createDiscussion(idKitab, title, content).onSuccess {
                _toastMessage.value = "Topik berhasil dibuat"
                loadDiscussions(idKitab)
                onCharts()
            }.onFailure {
                _toastMessage.value = it.message ?: "Gagal membuat topik"
            }
            _isSubmitting.value = false
        }
    }

    fun postReply(idDiscussion: Int, content: String, onSuccess: () -> Unit) {
        if (content.isBlank()) return

        _isSubmitting.value = true
        viewModelScope.launch {
            repository.replyDiscussion(idDiscussion, content).onSuccess {
                _toastMessage.value = "Berhasil membalas"
                loadDiscussionDetail(idDiscussion)
                onSuccess()
            }.onFailure {
                _toastMessage.value = it.message ?: "Gagal membalas"
            }
            _isSubmitting.value = false
        }
    }

    fun clearToast() {
        _toastMessage.value = null
    }
}
