package com.example.al_kutub.widget

import android.app.PendingIntent
import android.appwidget.AppWidgetManager
import android.appwidget.AppWidgetProvider
import android.content.Context
import android.content.Intent
import android.widget.RemoteViews
import com.example.al_kutub.MainActivity
import com.example.al_kutub.R
import com.example.al_kutub.data.repository.OfflineSyncRepository
import dagger.hilt.EntryPoint
import dagger.hilt.InstallIn
import dagger.hilt.android.EntryPointAccessors
import dagger.hilt.components.SingletonComponent
import kotlinx.coroutines.CoroutineScope
import kotlinx.coroutines.Dispatchers
import kotlinx.coroutines.launch

class AlKutubWidget : AppWidgetProvider() {

    @EntryPoint
    @InstallIn(SingletonComponent::class)
    interface WidgetEntryPoint {
        fun offlineSyncRepository(): OfflineSyncRepository
    }

    override fun onUpdate(
        context: Context,
        appWidgetManager: AppWidgetManager,
        appWidgetIds: IntArray
    ) {
        for (appWidgetId in appWidgetIds) {
            updateAppWidget(context, appWidgetManager, appWidgetId)
        }
    }

    private fun updateAppWidget(
        context: Context,
        appWidgetManager: AppWidgetManager,
        appWidgetId: Int
    ) {
        val views = RemoteViews(context.packageName, R.layout.widget_layout)

        // Set pending intent to open app
        val intent = Intent(context, MainActivity::class.java)
        val pendingIntent = PendingIntent.getActivity(
            context, 0, intent,
            PendingIntent.FLAG_UPDATE_CURRENT or PendingIntent.FLAG_IMMUTABLE
        )
        views.setOnClickPendingIntent(R.id.widget_container, pendingIntent)

        // Load data in background
        val entryPoint = EntryPointAccessors.fromApplication(
            context.applicationContext,
            WidgetEntryPoint::class.java
        )
        val repository = entryPoint.offlineSyncRepository()

        CoroutineScope(Dispatchers.IO).launch {
            val histories = repository.getCachedHistories()
            val lastRead = histories.firstOrNull()

            if (lastRead != null) {
                views.setTextViewText(R.id.widget_kitab_title, lastRead.kitab?.judul ?: "Tidak diketahui")
                val progress = if (lastRead.total_pages > 0) {
                    (lastRead.current_page.toFloat() / lastRead.total_pages.toFloat() * 100).toInt()
                } else {
                    0
                }
                views.setProgressBar(R.id.widget_progress_bar, 100, progress, false)
                views.setTextViewText(R.id.widget_last_read_label, "Lanjut Membaca (Halaman ${lastRead.current_page}):")
            } else {
                views.setTextViewText(R.id.widget_kitab_title, "Belum ada riwayat")
                views.setProgressBar(R.id.widget_progress_bar, 100, 0, false)
            }

            appWidgetManager.updateAppWidget(appWidgetId, views)
        }
    }
}
