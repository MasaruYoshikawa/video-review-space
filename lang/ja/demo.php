<?php

return [

    //common
    'songname' => 'プロジェクト名',
    'demoname' => 'カット名',
    'description' => '編集メモ',
    'back' => '戻る',
    'delete' => '削除',

    //index
    'title' => 'カット一覧',
    'composer' => '編集者',
    'download' => 'Download',
    'numberofcomment' => 'コメント数',
    'updatedate' => '更新日',
    'deleteconfirm' => 'このカットを削除してもよろしいですか？',

    //form
    'file' => '動画ファイル',
    'choose_file' => 'ファイルを選択',
    'no_file_chosen' => '選択されていません',
    'uploading' => 'アップロード中...',
    'add' => '追加',
    'save' => '保存',
    'updated' => 'カット情報を更新しました。',
    'supported_formats' => '対応形式: MP4, MOV, WebM, MKV, M4V（音声ファイルも可）',
    'max_file_size' => '最大 :size',
    'file_too_large_error' => 'ファイルサイズが上限（:size）を超えています。',
    'empty_file_error' => 'ファイルサイズが0バイトです。ファイルを確認してください。',
    'select_file_error' => 'アップロードするファイルを選択してください。',
    'enter_name_error' => 'カット名を入力してください。',

    //create
    'adddemo' => 'カットを追加',

    //edit & player
    'preview' => 'プレビュー',
    'comment' => '修正コメント',
    'addcomment' => 'コメント追加',
    'member' => 'レビュアー',
    'deletecommentconfirm' => 'コメントを削除してもよろしいですか？',
    'pin_time' => '現在のタイムコードを添付',
    'clear_time' => 'タイムコードを解除',
    'open_audio' => '別タブで開く',
    'processing_preview' => '再生用プレビューを生成中...',
    'shortcuts_hint' => 'ショートカット: J (-5秒) / K (再生) / L (+5秒) / , . (1コマ)',

    // AI video review
    'ai_review_title' => 'AI動画レビュー',
    'ai_review_subtitle' => 'Gemini AIが映像と音声を解析し、タイムコード付きの改善提案を作成します。',
    'ai_focus_label' => 'レビュー観点',
    'ai_focus_general' => '総合レビュー（YouTube向け）',
    'ai_focus_hook_pacing' => '冒頭フック・テンポ重視',
    'ai_focus_audio_visual' => '音声・テロップ・見やすさ重視',
    'ai_run_button' => 'AIレビューを実行',
    'ai_rerun_button' => '再レビューを実行',
    'ai_running' => '解析中...',
    'ai_privacy_notice' => '※実行すると、解析のため動画データをGoogle Gemini APIへ一時送信し、完了後に削除します。',
    'ai_remaining_quota' => '本日の残り回数: :remaining / :limit',
    'ai_analyzing_notice' => 'AIが映像と音声を解析しています（30秒〜1分ほどお待ちください）…完了すると自動で表示されます。',
    'ai_score_label' => '総合スコア',
    'ai_strengths_title' => '良かった点',
    'ai_suggestions_title' => 'タイムコード付き改善提案（クリックで該当秒へジャンプ）',
    'ai_priority_high' => '優先度: 高',
    'ai_priority_medium' => '優先度: 中',
    'ai_priority_low' => '優先度: 低',
    'ai_quote_to_comment' => 'コメント欄に引用',
    'ai_not_configured' => 'AIレビュー機能は現在設定されていません。',
    'ai_already_running' => 'このカットのAIレビューは現在実行中です。完了までお待ちください。',
    'ai_duration_exceeded' => 'AIレビューは最大 :minutes 分までの動画に対応しています。',
    'ai_daily_limit_reached' => '本日のAIレビュー上限（1日 :limit 回）に達しました。明日再度お試しください。',
    'ai_failed_generic' => 'AIレビューの生成に失敗しました。時間をおいて再度お試しください。',

    // comment resolve & NLE marker export
    'status' => '対応状況',
    'status_unresolved' => '未対応',
    'status_resolved' => '修正済み',
    'mark_resolved' => '修正済みにする',
    'mark_unresolved' => '未対応に戻す',
    'resolved_by' => '修正済み（:name）',
    'filter_all' => 'すべて',
    'filter_unresolved' => '未対応',
    'filter_resolved' => '修正済み',
    'no_comments_match' => '該当するコメントはありません。',
    'export_markers_label' => '編集ソフト用マーカー出力',
    'export_premiere_hint' => 'Adobe Premiere Pro にそのまま読み込めるマーカーCSVをダウンロード',
    'export_davinci_hint' => 'DaVinci Resolve のタイムラインマーカー用EDLをダウンロード',

    // on-video drawing annotations
    'annotation_draw' => '映像に描画',
    'annotation_done' => '描画モード終了',
    'annotation_hint' => '一時停止した映像の上をドラッグして矢印や枠を描き、下のコメントと一緒に保存できます',
    'annotation_undo' => '1つ戻す',
    'annotation_clear' => '消去',
    'annotation_close' => '描画を閉じる',
    'annotation_attached' => '映像への描画あり',
    'annotation_badge' => '描画あり',
    'annotation_view' => 'クリックして映像上の描画を表示',
    'tool_arrow' => '矢印',
    'tool_rect' => '四角',
    'tool_circle' => '丸',
    'tool_pen' => 'ペン',

];
