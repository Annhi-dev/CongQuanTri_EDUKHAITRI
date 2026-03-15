<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use App\Models\Contact;

class ContactController extends Controller
{
    /**
     * Hiển thị trang liên hệ
     */
    public function index()
    {
        $contactInfo = [
            'address' => '123 Đường ABC, Quận XYZ, TP.HCM',
            'phone' => '(028) 1234 5678',
            'email' => 'info@edukhaitri.com',
            'working_hours' => 'Thứ 2 - Thứ 6: 8:00 - 17:00',
            'map' => 'https://maps.google.com/?q=...'
        ];
        
        return view('contact.index', compact('contactInfo'));
    }

    /**
     * Xử lý gửi liên hệ
     */
    public function send(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:5000',
        ], [
            'name.required' => 'Vui lòng nhập họ tên',
            'email.required' => 'Vui lòng nhập email',
            'email.email' => 'Email không hợp lệ',
            'subject.required' => 'Vui lòng nhập tiêu đề',
            'message.required' => 'Vui lòng nhập nội dung'
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // Lưu vào database
        $contact = Contact::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'subject' => $request->subject,
            'message' => $request->message,
            'status' => 'pending'
        ]);

        // Gửi email thông báo cho admin (nếu đã cấu hình mail)
        try {
            Mail::send('emails.contact', ['contact' => $contact], function ($message) use ($contact) {
                $message->to('admin@edukhaitri.com')
                        ->subject('Liên hệ mới từ: ' . $contact->name)
                        ->from($contact->email, $contact->name);
            });
        } catch (\Exception $e) {
            // Log lỗi nếu không gửi được email
            \Log::error('Không thể gửi email: ' . $e->getMessage());
        }

        // Gửi email xác nhận cho người dùng
        try {
            Mail::send('emails.contact-confirmation', ['contact' => $contact], function ($message) use ($contact) {
                $message->to($contact->email, $contact->name)
                        ->subject('Xác nhận đã nhận được liên hệ');
            });
        } catch (\Exception $e) {
            \Log::error('Không thể gửi email xác nhận: ' . $e->getMessage());
        }

        return back()->with('success', 'Cảm ơn bạn đã liên hệ! Chúng tôi sẽ phản hồi trong thời gian sớm nhất.');
    }

    /**
     * Hiển thị FAQ
     */
    public function faq()
    {
        $faqs = [
            [
                'question' => 'Làm thế nào để đăng ký khóa học?',
                'answer' => 'Bạn có thể đăng ký khóa học bằng cách tạo tài khoản, sau đó chọn khóa học và nhấn nút "Đăng ký".'
            ],
            [
                'question' => 'Học phí được thanh toán như thế nào?',
                'answer' => 'Chúng tôi chấp nhận thanh toán qua chuyển khoản ngân hàng, ví điện tử MoMo, VNPay và thẻ tín dụng.'
            ],
            [
                'question' => 'Có được hoàn học phí không?',
                'answer' => 'Bạn có thể yêu cầu hoàn học phí trong vòng 7 ngày đầu tiên nếu không hài lòng với khóa học.'
            ],
            [
                'question' => 'Làm thế nào để liên hệ với giảng viên?',
                'answer' => 'Sau khi đăng ký khóa học, bạn có thể liên hệ với giảng viên qua hệ thống tin nhắn nội bộ.'
            ]
        ];
        
        return view('contact.faq', compact('faqs'));
    }

    /**
     * Hiển thị chính sách bảo mật
     */
    public function privacy()
    {
        return view('contact.privacy');
    }

    /**
     * Hiển thị điều khoản sử dụng
     */
    public function terms()
    {
        return view('contact.terms');
    }

    /**
     * Hiển thị hướng dẫn thanh toán
     */
    public function paymentGuide()
    {
        $paymentMethods = [
            [
                'name' => 'Chuyển khoản ngân hàng',
                'icon' => '🏦',
                'instructions' => 'Chuyển tiền đến tài khoản: \nNgân hàng Vietcombank\nSố TK: 123456789\nChủ TK: EDUKHAITRI\nNội dung: [Mã học viên] - [Tên khóa học]'
            ],
            [
                'name' => 'Ví MoMo',
                'icon' => '📱',
                'instructions' => 'Quét mã QR hoặc nhập số điện thoại 0123456789 để thanh toán'
            ],
            [
                'name' => 'VNPay',
                'icon' => '💳',
                'instructions' => 'Thanh toán qua VNPay với thẻ ATM nội địa hoặc thẻ quốc tế'
            ]
        ];
        
        return view('contact.payment-guide', compact('paymentMethods'));
    }
}