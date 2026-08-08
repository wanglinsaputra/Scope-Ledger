@include('errors._error', [
    'title' => __('errors.404_title', ['app' => config('app.name')]),
    'label' => __('errors.error_code', ['code' => '404']),
    'code' => '4<span class="text-leaf">0</span>4',
    'message' => __('errors.404_message'),
])