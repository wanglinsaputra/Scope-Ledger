@include('errors._error', [
    'title' => __('errors.500_title', ['app' => config('app.name')]),
    'label' => __('errors.error_code', ['code' => '500']),
    'code' => '5<span class="text-stamp">0</span>0',
    'message' => __('errors.500_message'),
])