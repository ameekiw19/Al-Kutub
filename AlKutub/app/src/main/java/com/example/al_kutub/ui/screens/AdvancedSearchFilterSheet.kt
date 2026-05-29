package com.example.al_kutub.ui.screens

import androidx.compose.foundation.layout.Arrangement
import androidx.compose.foundation.layout.Column
import androidx.compose.foundation.layout.Row
import androidx.compose.foundation.layout.Spacer
import androidx.compose.foundation.layout.fillMaxWidth
import androidx.compose.foundation.layout.height
import androidx.compose.foundation.layout.navigationBarsPadding
import androidx.compose.foundation.layout.padding
import androidx.compose.foundation.lazy.LazyColumn
import androidx.compose.foundation.lazy.LazyRow
import androidx.compose.foundation.lazy.items
import androidx.compose.foundation.shape.RoundedCornerShape
import androidx.compose.material3.Button
import androidx.compose.material3.ExperimentalMaterial3Api
import androidx.compose.material3.FilterChip
import androidx.compose.material3.FilterChipDefaults
import androidx.compose.material3.MaterialTheme
import androidx.compose.material3.ModalBottomSheet
import androidx.compose.material3.RadioButton
import androidx.compose.material3.Text
import androidx.compose.material3.TextButton
import androidx.compose.material3.rememberModalBottomSheetState
import androidx.compose.runtime.Composable
import androidx.compose.runtime.getValue
import androidx.compose.runtime.mutableStateOf
import androidx.compose.runtime.remember
import androidx.compose.runtime.setValue
import androidx.compose.ui.Alignment
import androidx.compose.ui.Modifier
import androidx.compose.ui.text.font.FontWeight
import androidx.compose.ui.unit.dp
import com.example.al_kutub.model.SortOrder
import androidx.compose.ui.graphics.Color
import androidx.compose.ui.unit.sp
import com.example.al_kutub.model.SearchFilter
import com.example.al_kutub.model.SortOption

private val FilterGreen = Color(0xFF1B5E3B)
private val FilterGold = Color(0xFFC8A951)
private val FilterPrimary = Color(0xFF1A2E1A)
private val FilterSecondary = Color(0xFF6B5E4E)
private val FilterBackground = Color(0xFFFAFAF5)

@OptIn(ExperimentalMaterial3Api::class)
@Composable
fun AdvancedSearchFilterSheet(
    filter: SearchFilter,
    onFilterChange: (SearchFilter) -> Unit,
    onApply: () -> Unit,
    onReset: () -> Unit,
    onDismiss: () -> Unit,
    availableCategories: List<String> = emptyList(),
    availableAuthors: List<String> = emptyList(),
    availableLanguages: List<String> = emptyList()
) {
    var localFilter by remember(filter) { mutableStateOf(filter) }

    ModalBottomSheet(
        onDismissRequest = onDismiss,
        sheetState = rememberModalBottomSheetState(skipPartiallyExpanded = true),
        containerColor = FilterBackground
    ) {
        Column(
            modifier = Modifier
                .fillMaxWidth()
                .padding(16.dp)
                .navigationBarsPadding()
        ) {
            Row(
                modifier = Modifier.fillMaxWidth(),
                horizontalArrangement = Arrangement.SpaceBetween,
                verticalAlignment = Alignment.CenterVertically
            ) {
                Text(
                    text = "Filter Pencarian",
                    style = MaterialTheme.typography.titleLarge,
                    fontWeight = FontWeight.ExtraBold,
                    color = FilterPrimary
                )

                Row(verticalAlignment = Alignment.CenterVertically) {
                    TextButton(
                        onClick = {
                            localFilter = filter.copy(
                                categories = emptyList(),
                                authors = emptyList(),
                                languages = emptyList(),
                                sortBy = SortOption.RELEVANCE,
                                sortOrder = SortOrder.DESC
                            )
                            onReset()
                        }
                    ) {
                        Text("Reset", color = FilterSecondary, fontWeight = FontWeight.Bold)
                    }

                    Spacer(modifier = Modifier.padding(horizontal = 4.dp))

                    Button(
                        onClick = {
                            onFilterChange(localFilter)
                            onApply()
                            onDismiss()
                        },
                        colors = androidx.compose.material3.ButtonDefaults.buttonColors(containerColor = FilterGreen),
                        shape = RoundedCornerShape(12.dp)
                    ) {
                        Text("Terapkan", color = Color.White, fontWeight = FontWeight.Bold)
                    }
                }
            }

            Spacer(modifier = Modifier.height(16.dp))

            LazyColumn(verticalArrangement = Arrangement.spacedBy(16.dp)) {
                if (availableCategories.isNotEmpty()) {
                    item {
                        FilterSection(title = "Kategori") {
                            FilterChipRow(
                                options = availableCategories,
                                selectedOptions = localFilter.categories,
                                onSelectionChange = { selected ->
                                    localFilter = localFilter.copy(categories = selected)
                                }
                            )
                        }
                    }
                }

                if (availableAuthors.isNotEmpty()) {
                    item {
                        FilterSection(title = "Penulis") {
                            FilterChipRow(
                                options = availableAuthors,
                                selectedOptions = localFilter.authors,
                                onSelectionChange = { selected ->
                                    localFilter = localFilter.copy(authors = selected)
                                }
                            )
                        }
                    }
                }

                if (availableLanguages.isNotEmpty()) {
                    item {
                        FilterSection(title = "Bahasa") {
                            FilterChipRow(
                                options = availableLanguages,
                                selectedOptions = localFilter.languages,
                                onSelectionChange = { selected ->
                                    localFilter = localFilter.copy(languages = selected)
                                }
                            )
                        }
                    }
                }

                item {
                    FilterSection(title = "Urutkan") {
                        LazyRow(horizontalArrangement = Arrangement.spacedBy(8.dp)) {
                            items(SortOption.entries.toList()) { option ->
                                FilterChip(
                                    selected = localFilter.sortBy == option,
                                    onClick = { localFilter = localFilter.copy(sortBy = option) },
                                    label = { Text(option.label) },
                                    enabled = true,
                                    colors = FilterChipDefaults.filterChipColors(
                                        selectedContainerColor = FilterGreen,
                                        selectedLabelColor = Color.White,
                                        labelColor = FilterSecondary
                                    ),
                                    border = FilterChipDefaults.filterChipBorder(
                                        enabled = true,
                                        selected = localFilter.sortBy == option,
                                        selectedBorderColor = FilterGreen,
                                        borderColor = FilterSecondary.copy(alpha = 0.3f)
                                    )
                                )
                            }
                        }

                        Spacer(modifier = Modifier.height(12.dp))

                        Row(
                            horizontalArrangement = Arrangement.spacedBy(16.dp),
                            verticalAlignment = Alignment.CenterVertically
                        ) {
                            Row(verticalAlignment = Alignment.CenterVertically) {
                                RadioButton(
                                    selected = localFilter.sortOrder == SortOrder.DESC,
                                    onClick = { localFilter = localFilter.copy(sortOrder = SortOrder.DESC) },
                                    enabled = true,
                                    colors = androidx.compose.material3.RadioButtonDefaults.colors(selectedColor = FilterGreen)
                                )
                                Text("Terbaru", color = FilterPrimary, fontSize = 14.sp)
                            }

                            Row(verticalAlignment = Alignment.CenterVertically) {
                                RadioButton(
                                    selected = localFilter.sortOrder == SortOrder.ASC,
                                    onClick = { localFilter = localFilter.copy(sortOrder = SortOrder.ASC) },
                                    enabled = true,
                                    colors = androidx.compose.material3.RadioButtonDefaults.colors(selectedColor = FilterGreen)
                                )
                                Text("Terlama", color = FilterPrimary, fontSize = 14.sp)
                            }
                        }
                    }
                }
            }
        }
    }
}

@Composable
private fun FilterSection(
    title: String,
    content: @Composable () -> Unit
) {
    Column {
        Text(
            text = title,
            style = MaterialTheme.typography.titleSmall,
            fontWeight = FontWeight.Bold,
            color = FilterPrimary,
            modifier = Modifier.padding(bottom = 8.dp)
        )
        content()
    }
}

@Composable
private fun FilterChipRow(
    options: List<String>,
    selectedOptions: List<String>,
    onSelectionChange: (List<String>) -> Unit
) {
    LazyRow(horizontalArrangement = Arrangement.spacedBy(8.dp)) {
        items(options) { option ->
            FilterChip(
                selected = selectedOptions.contains(option),
                onClick = {
                    val nextSelection = if (selectedOptions.contains(option)) {
                        selectedOptions - option
                    } else {
                        selectedOptions + option
                    }
                    onSelectionChange(nextSelection)
                },
                label = { Text(option) },
                enabled = true,
                colors = FilterChipDefaults.filterChipColors(
                    selectedContainerColor = FilterGreen,
                    selectedLabelColor = Color.White,
                    labelColor = FilterSecondary
                ),
                border = FilterChipDefaults.filterChipBorder(
                    enabled = true,
                    selected = selectedOptions.contains(option),
                    selectedBorderColor = FilterGreen,
                    borderColor = FilterSecondary.copy(alpha = 0.3f)
                )
            )
        }
    }
}
