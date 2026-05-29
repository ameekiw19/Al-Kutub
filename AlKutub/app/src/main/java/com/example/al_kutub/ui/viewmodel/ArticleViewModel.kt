package com.example.al_kutub.ui.viewmodel

import androidx.lifecycle.ViewModel
import androidx.lifecycle.viewModelScope
import com.example.al_kutub.data.repository.ArticleRepository
import com.example.al_kutub.model.Article
import dagger.hilt.android.lifecycle.HiltViewModel
import kotlinx.coroutines.flow.MutableStateFlow
import kotlinx.coroutines.flow.StateFlow
import kotlinx.coroutines.flow.asStateFlow
import kotlinx.coroutines.launch
import javax.inject.Inject

sealed class ArticleUiState {
    object Loading : ArticleUiState()
    data class Success(val articles: List<Article>) : ArticleUiState()
    data class Error(val message: String) : ArticleUiState()
}

sealed class ArticleDetailUiState {
    object Loading : ArticleDetailUiState()
    data class Success(val article: Article) : ArticleDetailUiState()
    data class Error(val message: String) : ArticleDetailUiState()
}

@HiltViewModel
class ArticleViewModel @Inject constructor(
    private val repository: ArticleRepository
) : ViewModel() {

    private val _uiState = MutableStateFlow<ArticleUiState>(ArticleUiState.Loading)
    val uiState: StateFlow<ArticleUiState> = _uiState.asStateFlow()

    private val _detailUiState = MutableStateFlow<ArticleDetailUiState>(ArticleDetailUiState.Loading)
    val detailUiState: StateFlow<ArticleDetailUiState> = _detailUiState.asStateFlow()

    private val _categories = MutableStateFlow<List<String>>(emptyList())
    val categories: StateFlow<List<String>> = _categories.asStateFlow()

    fun loadArticles(kategori: String? = null, search: String? = null) {
        _uiState.value = ArticleUiState.Loading
        viewModelScope.launch {
            repository.getArticles(kategori, search).onSuccess { list ->
                _uiState.value = ArticleUiState.Success(list)
                // Extract unique categories from the list if not filtering
                if (kategori == null && search == null) {
                    _categories.value = list.map { it.kategori }.distinct()
                }
            }.onFailure {
                _uiState.value = ArticleUiState.Error(it.message ?: "Gagal memuat artikel")
            }
        }
    }

    fun loadArticleDetail(idOrSlug: String) {
        _detailUiState.value = ArticleDetailUiState.Loading
        viewModelScope.launch {
            repository.getArticleDetail(idOrSlug).onSuccess {
                _detailUiState.value = ArticleDetailUiState.Success(it)
            }.onFailure {
                _detailUiState.value = ArticleDetailUiState.Error(it.message ?: "Gagal memuat detail artikel")
            }
        }
    }
}
