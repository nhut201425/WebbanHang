<?php
namespace App\View\Components;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
class Alert extends Component
{
    // Thuộc tính $type sẽ nhận từ bên ngoài
    public $type;
    // Hàm khởi tạo để nhận dữ liệu truyền vào
    public function __construct($type = 'info')
    {
        $this->type = $type;
    }
    // Hàm trả về view của component
    public function render(): View|Closure|string
    {
        return view('components.alert');
    }
}