<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\Showtime;

class ShowtimeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'movie_id' => 'required|exists:movies,id',
            'hall_id' => 'required|exists:halls,id',
            'date' => 'required|date|after_or_equal:today',
            'start_time' => 'required|string',
            'end_time' => 'required|string',
            'ticket_price' => 'required|numeric|min:0',
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            if (!$this->date || !$this->start_time || !$this->end_time) return;

            $newStartAbsolute = strtotime($this->date . ' ' . $this->start_time);
            $newEndAbsolute = strtotime($this->date . ' ' . $this->end_time);

            if ($newStartAbsolute && $newEndAbsolute) {
                
                if ($newEndAbsolute <= $newStartAbsolute) {
                    $startHour = date('H', $newStartAbsolute);
                    $endHour = date('H', $newEndAbsolute);

                    if (!($startHour >= 18 && $endHour <= 6)) {
                        $validator->errors()->add('end_time', 'The end time must be after start time, unless it spans past midnight (starts after 18:00 and ends before 06:00).');
                    } else {
                        $newEndAbsolute += 86400; // Add 24 hours to end time
                    }
                }

                // To check overlaps for shows that might span across days, we need to get shows from the previous day, today, and tomorrow.
                $previousDate = date('Y-m-d', strtotime($this->date . ' -1 day'));
                $nextDate = date('Y-m-d', strtotime($this->date . ' +1 day'));

                $overlappingShowtimes = Showtime::where('hall_id', $this->hall_id)
                    ->whereIn('date', [$previousDate, $this->date, $nextDate])
                    ->when($this->route('showtime'), function ($query, $showtime) {
                        return $query->where('id', '!=', $showtime->id);
                    })
                    ->get();

                foreach ($overlappingShowtimes as $existingShow) {
                    $existingStartAbsolute = strtotime($existingShow->date . ' ' . $existingShow->start_time);
                    $existingEndAbsolute = strtotime($existingShow->date . ' ' . $existingShow->end_time);

                    if ($existingEndAbsolute <= $existingStartAbsolute) {
                        $existingEndAbsolute += 86400; // Add 24 hours to existing end time
                    }

                    $bufferTime = 900; // 15 mins buffer between shows

                    if (($newStartAbsolute < ($existingEndAbsolute + $bufferTime)) && ($newEndAbsolute > ($existingStartAbsolute - $bufferTime))) {
                        $validator->errors()->add('start_time', 'This showtime overlaps with an existing show in this hall. Please choose a different time.');
                        break;
                    }
                }
            }
        });
    }
}

