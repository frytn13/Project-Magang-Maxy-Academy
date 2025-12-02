<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'description', 'start_date', 'end_date', 'location', 'icon',
    ];

    protected $dates = ['start_date', 'end_date'];

    public function getStatus()
    {
        $now = Carbon::now();
        $startDate = Carbon::parse($this->start_date);
        $endDate = $this->end_date ? Carbon::parse($this->end_date) : null;

        if ($endDate && $now->isAfter($endDate)) {
            return 'past';
        } elseif ($now->isBetween($startDate, $endDate ?: $startDate->endOfDay())) {
            return 'ongoing';
        } else {
            return 'upcoming';
        }
    }

    public function getStatusText()
    {
        return match($this->getStatus()) {
            'past' => 'Selesai',
            'ongoing' => 'Berlangsung',
            'upcoming' => 'Mendatang',
            default => 'Tidak Diketahui'
        };
    }

    public function getStatusColor()
    {
        return match($this->getStatus()) {
            'past' => 'secondary',
            'ongoing' => 'success',
            'upcoming' => 'primary',
            default => 'light'
        };
    }

    public function getStatusIcon()
    {
        return match($this->getStatus()) {
            'past' => 'history',
            'ongoing' => 'play-circle',
            'upcoming' => 'clock',
            default => 'question-circle'
        };
    }

    public function getEventIcon()
    {
        if ($this->icon) {
            return $this->icon;
        }

        // Auto-generate icon based on event name keywords
        $name = strtolower($this->name);

        if (str_contains($name, 'seminar') || str_contains($name, 'workshop')) {
            return 'fa-chalkboard-teacher';
        } elseif (str_contains($name, 'kesehatan') || str_contains($name, 'health')) {
            return 'fa-heartbeat';
        } elseif (str_contains($name, 'gizi') || str_contains($name, 'nutrition')) {
            return 'fa-apple-alt';
        } elseif (str_contains($name, 'teknologi') || str_contains($name, 'tech')) {
            return 'fa-laptop-code';
        } elseif (str_contains($name, 'bisnis') || str_contains($name, 'business')) {
            return 'fa-briefcase';
        } elseif (str_contains($name, 'pendidikan') || str_contains($name, 'education')) {
            return 'fa-graduation-cap';
        } elseif (str_contains($name, 'olahraga') || str_contains($name, 'sport')) {
            return 'fa-running';
        } elseif (str_contains($name, 'musik') || str_contains($name, 'music')) {
            return 'fa-music';
        } elseif (str_contains($name, 'seni') || str_contains($name, 'art')) {
            return 'fa-palette';
        } elseif (str_contains($name, 'konferensi') || str_contains($name, 'conference')) {
            return 'fa-users-cog';
        } elseif (str_contains($name, 'pelatihan') || str_contains($name, 'training')) {
            return 'fa-user-graduate';
        } elseif (str_contains($name, 'webinar')) {
            return 'fa-video';
        } elseif (str_contains($name, 'komunitas') || str_contains($name, 'community')) {
            return 'fa-users';
        } elseif (str_contains($name, 'makanan') || str_contains($name, 'food')) {
            return 'fa-utensils';
        } elseif (str_contains($name, 'minuman') || str_contains($name, 'drink')) {
            return 'fa-coffee';
        } elseif (str_contains($name, 'festival')) {
            return 'fa-guitar';
        } elseif (str_contains($name, 'pameran') || str_contains($name, 'exhibition')) {
            return 'fa-images';
        } elseif (str_contains($name, 'kompetisi') || str_contains($name, 'competition')) {
            return 'fa-trophy';
        } elseif (str_contains($name, 'rapat') || str_contains($name, 'meeting')) {
            return 'fa-handshake';
        } elseif (str_contains($name, 'diskusi') || str_contains($name, 'discussion')) {
            return 'fa-comments';
        } elseif (str_contains($name, 'presentasi') || str_contains($name, 'presentation')) {
            return 'fa-presentation';
        } elseif (str_contains($name, 'kuliah') || str_contains($name, 'lecture')) {
            return 'fa-book-open';
        } elseif (str_contains($name, 'ceramah') || str_contains($name, 'talk')) {
            return 'fa-microphone';
        } elseif (str_contains($name, 'acara') || str_contains($name, 'event')) {
            return 'fa-calendar-star';
        } else {
            return 'fa-calendar-alt';
        }
    }
}
