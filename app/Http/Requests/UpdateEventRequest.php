<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateEventRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        // Get the event ID from the route parameter
        $eventId = $this->route('event') ?? $this->route('id');

        return [
            'title' => 'sometimes|required|string|max:255|unique:events,title,' . $eventId,
            'description' => 'sometimes|required|string|min:10',
            'start_date' => 'sometimes|required|date|after_or_equal:today',
            'end_date' => 'sometimes|required|date|after:start_date',
            'location' => 'sometimes|required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'sometimes|required|in:active,inactive,draft',
            'capacity' => 'sometimes|required|integer|min:1',
        ];
    }

    /**
     * Get custom messages for validation errors.
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Tiêu đề sự kiện là bắt buộc',
            'title.unique' => 'Tiêu đề sự kiện này đã tồn tại',
            'description.required' => 'Mô tả sự kiện là bắt buộc',
            'description.min' => 'Mô tả phải có ít nhất 10 ký tự',
            'start_date.required' => 'Ngày bắt đầu là bắt buộc',
            'start_date.after_or_equal' => 'Ngày bắt đầu phải từ hôm nay trở đi',
            'end_date.required' => 'Ngày kết thúc là bắt buộc',
            'end_date.after' => 'Ngày kết thúc phải sau ngày bắt đầu',
            'location.required' => 'Địa điểm sự kiện là bắt buộc',
            'status.required' => 'Trạng thái sự kiện là bắt buộc',
            'status.in' => 'Trạng thái không hợp lệ',
            'capacity.required' => 'Sức chứa là bắt buộc',
            'capacity.min' => 'Sức chứa phải ít nhất 1',
        ];
    }

    /**
     * Get custom attributes for validation errors.
     */
    public function attributes(): array
    {
        return [
            'title' => 'tiêu đề',
            'description' => 'mô tả',
            'start_date' => 'ngày bắt đầu',
            'end_date' => 'ngày kết thúc',
            'location' => 'địa điểm',
            'image' => 'hình ảnh',
            'status' => 'trạng thái',
            'capacity' => 'sức chứa',
        ];
    }
}
