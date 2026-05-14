<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Component</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <x-alert>Bạn đã tạo component thành công</x-alert>
    <x-alert type="success">Thao tác thành công!</x-alert>
    <x-alert type="danger">Đã xảy ra lỗi!</x-alert>
</body>
</html>