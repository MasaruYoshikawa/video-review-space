<?php

return [

    //common
    'songname' => 'Project',
    'demoname' => 'Cut Name',
    'description' => 'Revision Notes',
    'back' => 'Back',

    //index
    'title' => 'Video Cuts',
    'composer' => 'Editor',
    'download' => 'Download',
    'numberofcomment' => 'Notes',
    'updatedate' => 'Updated',
    'deleteconfirm' => 'Are you sure you want to delete this cut?',
    'delete' => 'Delete',

    //form
    'file' => 'Video File',
    'choose_file' => 'Choose file',
    'no_file_chosen' => 'No file chosen',
    'uploading' => 'Uploading...',
    'add' => 'Upload Cut',
    'save' => 'Save',
    'updated' => 'Cut details updated.',
    'supported_formats' => 'Supported: MP4, MOV, WebM, MKV, M4V (and MP3/WAV audio)',
    'max_file_size' => 'Max :size',
    'file_too_large_error' => 'File exceeds the maximum upload size of :size.',
    'empty_file_error' => 'Selected file is 0 bytes. Please check the file.',
    'select_file_error' => 'Please select a file before uploading.',
    'enter_name_error' => 'Please enter a cut name.',

    //create
    'adddemo' => 'Upload New Cut',

    //edit & player
    'preview' => 'Preview',
    'comment' => 'Review Note',
    'addcomment' => 'Add Note',
    'member' => 'Reviewer',
    'deletecommentconfirm' => 'Are you sure you want to delete this review note?',
    'pin_time' => 'Pin current time',
    'clear_time' => 'Clear timestamp',
    'open_audio' => 'Open video in new tab',
    'processing_preview' => 'Generating web preview...',
    'shortcuts_hint' => 'Shortcuts: J (-5s) / K (Play) / L (+5s) / , . (Frame)',

    // AI video review
    'ai_review_title' => 'AI Video Review',
    'ai_review_subtitle' => 'Gemini AI analyzes visuals and audio to generate clickable timecoded improvement notes.',
    'ai_focus_label' => 'Review focus',
    'ai_focus_general' => 'Overall Review (YouTube)',
    'ai_focus_hook_pacing' => 'Hook & Pacing Focus',
    'ai_focus_audio_visual' => 'Audio, Captions & Clarity',
    'ai_run_button' => 'Run AI Review',
    'ai_rerun_button' => 'Re-run AI Review',
    'ai_running' => 'Analyzing...',
    'ai_privacy_notice' => 'Running AI Review temporarily sends this cut to Google Gemini API for analysis and deletes it afterward.',
    'ai_remaining_quota' => 'Remaining today: :remaining / :limit',
    'ai_analyzing_notice' => 'AI is watching and analyzing your video (typically 30–60s). Results will appear automatically.',
    'ai_score_label' => 'Overall Score',
    'ai_strengths_title' => 'Strengths',
    'ai_suggestions_title' => 'Timecoded Improvement Suggestions (click timestamp to seek)',
    'ai_priority_high' => 'High',
    'ai_priority_medium' => 'Medium',
    'ai_priority_low' => 'Low',
    'ai_quote_to_comment' => 'Quote to note',
    'ai_not_configured' => 'AI video review is not configured yet.',
    'ai_already_running' => 'An AI review is already running for this cut. Please wait for it to finish.',
    'ai_duration_exceeded' => 'AI review supports videos up to :minutes minutes long.',
    'ai_daily_limit_reached' => 'Daily AI review limit (:limit/day) reached. Please try again tomorrow.',
    'ai_failed_generic' => 'AI review failed. Please try again later.',

    // comment resolve & NLE marker export
    'status' => 'Status',
    'status_unresolved' => 'Open',
    'status_resolved' => 'Resolved',
    'mark_resolved' => 'Mark as resolved',
    'mark_unresolved' => 'Reopen note',
    'resolved_by' => 'Resolved by :name',
    'filter_all' => 'All',
    'filter_unresolved' => 'Open',
    'filter_resolved' => 'Resolved',
    'no_comments_match' => 'No comments match this filter.',
    'export_markers_label' => 'Export NLE Markers',
    'export_premiere_hint' => 'Download Premiere Pro marker CSV',
    'export_davinci_hint' => 'Download DaVinci Resolve timeline marker EDL',

    // on-video drawing annotations
    'annotation_draw' => 'Draw on Video',
    'annotation_done' => 'Finish Drawing',
    'annotation_hint' => 'Drag directly over the paused frame to draw, then submit your note below',
    'annotation_undo' => 'Undo',
    'annotation_clear' => 'Clear',
    'annotation_close' => 'Hide Drawing',
    'annotation_attached' => 'Drawing attached',
    'annotation_badge' => 'Drawing',
    'annotation_view' => 'Click to view drawing on frame',
    'tool_arrow' => 'Arrow',
    'tool_rect' => 'Box',
    'tool_circle' => 'Circle',
    'tool_pen' => 'Pen',

];
