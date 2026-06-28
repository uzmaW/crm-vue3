<?php

declare(strict_types=1);

namespace frontend\controllers\api;

use yii\rest\ActiveController;
use yii\filters\Cors;
use Yii;

class BookingController extends ActiveController
{
    public $modelClass = 'common\models\User';

    public function behaviors(): array
    {
        $behaviors = parent::behaviors();
        $behaviors['cors'] = [
            'class' => Cors::class,
        ];
        unset($behaviors['authenticator']);
        return $behaviors;
    }

    public function actions(): array
    {
        return [];
    }

    /**
     * Get all bookings
     */
    public function actionIndex(): array
    {
        return [
            'success' => true,
            'bookings' => [
                [
                    'id' => 1,
                    'title' => 'Team Meeting',
                    'start_time' => '2026-06-30T10:00:00',
                    'end_time' => '2026-06-30T11:00:00',
                    'date' => '2026-06-30',
                    'status' => 'confirmed',
                    'organizer' => 'John Doe',
                    'location' => 'Conference Room A',
                    'description' => 'Monthly team sync meeting',
                    'color' => '#3b82f6',
                ],
                [
                    'id' => 2,
                    'title' => 'Client Call',
                    'start_time' => '2026-06-30T14:00:00',
                    'end_time' => '2026-06-30T14:30:00',
                    'date' => '2026-06-30',
                    'status' => 'confirmed',
                    'organizer' => 'Jane Smith',
                    'location' => 'Online - Zoom',
                    'description' => 'Client onboarding call',
                    'color' => '#10b981',
                ],
                [
                    'id' => 3,
                    'title' => 'Product Demo',
                    'start_time' => '2026-07-01T09:30:00',
                    'end_time' => '2026-07-01T10:30:00',
                    'date' => '2026-07-01',
                    'status' => 'pending',
                    'organizer' => 'Mike Johnson',
                    'location' => 'Demo Room',
                    'description' => 'Product demonstration for new client',
                    'color' => '#f59e0b',
                ],
                [
                    'id' => 4,
                    'title' => 'Training Session',
                    'start_time' => '2026-07-02T13:00:00',
                    'end_time' => '2026-07-02T15:00:00',
                    'date' => '2026-07-02',
                    'status' => 'confirmed',
                    'organizer' => 'Sarah Chen',
                    'location' => 'Training Center',
                    'description' => 'New employee training',
                    'color' => '#8b5cf6',
                ],
                [
                    'id' => 5,
                    'title' => 'Board Meeting',
                    'start_time' => '2026-07-05T11:00:00',
                    'end_time' => '2026-07-05T12:30:00',
                    'date' => '2026-07-05',
                    'status' => 'confirmed',
                    'organizer' => 'David Wilson',
                    'location' => 'Board Room',
                    'description' => 'Quarterly board meeting',
                    'color' => '#ef4444',
                ],
            ],
            'stats' => [
                'total' => 5,
                'confirmed' => 4,
                'pending' => 1,
                'cancelled' => 0,
            ],
        ];
    }

    /**
     * Create a new booking
     */
    public function actionCreate(): array
    {
        $request = Yii::$app->request;
        $data = [
            'title' => $request->post('title', 'New Booking'),
            'start_time' => $request->post('start_time'),
            'end_time' => $request->post('end_time'),
            'date' => $request->post('date'),
            'description' => $request->post('description', ''),
            'location' => $request->post('location', ''),
            'status' => $request->post('status', 'confirmed'),
            'color' => $request->post('color', '#3b82f6'),
        ];

        return [
            'success' => true,
            'booking' => array_merge(['id' => rand(100, 999)], $data),
            'message' => 'Booking created successfully',
        ];
    }

    /**
     * Get calendar view data
     */
    public function actionCalendar(): array
    {
        return [
            'success' => true,
            'events' => [
                [
                    'id' => 1,
                    'title' => 'Team Meeting',
                    'start' => '2026-06-30T10:00:00',
                    'end' => '2026-06-30T11:00:00',
                    'allDay' => false,
                    'color' => '#3b82f6',
                    'borderColor' => '#1d4ed8',
                    'textColor' => '#ffffff',
                    'className' => 'fc-event-main',
                ],
                [
                    'id' => 2,
                    'title' => 'Client Call',
                    'start' => '2026-06-30T14:00:00',
                    'end' => '2026-06-30T14:30:00',
                    'allDay' => false,
                    'color' => '#10b981',
                    'borderColor' => '#059669',
                    'textColor' => '#ffffff',
                ],
                [
                    'id' => 3,
                    'title' => 'Product Demo',
                    'start' => '2026-07-01T09:30:00',
                    'end' => '2026-07-01T10:30:00',
                    'allDay' => false,
                    'color' => '#f59e0b',
                    'borderColor' => '#d97706',
                    'textColor' => '#ffffff',
                ],
                [
                    'id' => 4,
                    'title' => 'All Day Event',
                    'start' => '2026-07-03',
                    'end' => '2026-07-03',
                    'allDay' => true,
                    'color' => '#8b5cf6',
                    'borderColor' => '#7c3aed',
                    'textColor' => '#ffffff',
                ],
                [
                    'id' => 5,
                    'title' => 'Multi-day Event',
                    'start' => '2026-07-05',
                    'end' => '2026-07-07',
                    'allDay' => true,
                    'color' => '#ef4444',
                    'borderColor' => '#dc2626',
                    'textColor' => '#ffffff',
                ],
            ],
            'defaultView' => 'month',
            'header' => [
                'left' => 'prev,next today',
                'center' => 'title',
                'right' => 'month,agendaWeek,agendaDay',
            ],
        ];
    }

    /**
     * Get time slots for scheduling
     */
    public function actionSlots(): array
    {
        return [
            'success' => true,
            'date' => '2026-06-30',
            'slots' => [
                [
                    'time' => '09:00',
                    'available' => true,
                    'booked' => false,
                ],
                [
                    'time' => '09:30',
                    'available' => true,
                    'booked' => false,
                ],
                [
                    'time' => '10:00',
                    'available' => false,
                    'booked' => true,
                    'booking_id' => 1,
                    'booking_title' => 'Team Meeting',
                ],
                [
                    'time' => '10:30',
                    'available' => true,
                    'booked' => false,
                ],
                [
                    'time' => '11:00',
                    'available' => true,
                    'booked' => false,
                ],
                [
                    'time' => '14:00',
                    'available' => false,
                    'booked' => true,
                    'booking_id' => 2,
                    'booking_title' => 'Client Call',
                ],
            ],
        ];
    }

    /**
     * Cancel a booking
     */
    public function actionCancel(int $id): array
    {
        return [
            'success' => true,
            'id' => $id,
            'message' => 'Booking cancelled successfully',
        ];
    }

    /**
     * Reschedule a booking
     */
    public function actionReschedule(int $id): array
    {
        $request = Yii::$app->request;
        return [
            'success' => true,
            'id' => $id,
            'new_start' => $request->post('new_start'),
            'new_end' => $request->post('new_end'),
            'message' => 'Booking rescheduled successfully',
        ];
    }

    /**
     * Get availability for a specific date
     */
    public function actionAvailability(string $date): array
    {
        return [
            'success' => true,
            'date' => $date,
            'available' => true,
            'slots' => [
                '09:00-10:00',
                '11:00-12:00',
                '14:00-15:00',
                '16:00-17:00',
            ],
            'unavailable' => [
                '10:00-11:00',
                '14:00-15:00',
            ],
        ];
    }
}
