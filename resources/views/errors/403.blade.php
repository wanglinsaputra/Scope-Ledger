@include('errors._error', [
    'title' => __('errors.403_title', ['app' => config('app.name')]),
    'label' => __('errors.error_code', ['code' => '403']),
    'code' => '4<span class="text-stamp">0</span>3',
    'message' => __('errors.403_message'),
])