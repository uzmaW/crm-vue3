<?php

namespace frontend\tests\unit\controllers\api;

use frontend\controllers\api\BookingController;
use Yii;
use yii\base\Application;
use yii\web\Request;
use yii\web\Response;

/**
 * Unit tests for BookingController
 * 
 * @group api
 * @group booking
 */
class BookingControllerTest extends \Codeception\Test\Unit
{
    /**
     * @var BookingController
     */
    private $controller;

    /**
     * @var Application
     */
    private $app;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Mock Yii application
        $this->app = $this->getMockBuilder(Application::class)
            ->disableOriginalConstructor()
            ->getMock();
        
        Yii::setApp($this->app);
        
        // Create controller
        $this->controller = new BookingController('booking', Yii::$app);
        
        // Mock request and response
        Yii::$app->set('request', $this->getMockBuilder(Request::class)
            ->disableOriginalConstructor()
            ->getMock());
        
        Yii::$app->set('response', $this->getMockBuilder(Response::class)
            ->disableOriginalConstructor()
            ->getMock());
    }

    protected function tearDown(): void
    {
        parent::tearDown();
        Yii::setApp(null);
    }

    // ==================== INDEX ACTION TESTS ====================

    public function testActionIndexReturnsBookings()
    {
        $result = $this->controller->actionIndex();
        
        $this->assertIsArray($result);
        $this->assertArrayHasKey('success', $result);
        $this->assertArrayHasKey('bookings', $result);
        $this->assertArrayHasKey('stats', $result);
        $this->assertTrue($result['success']);
        $this->assertIsArray($result['bookings']);
        $this->assertIsArray($result['stats']);
    }

    public function testActionIndexBookingStructure()
    {
        $result = $this->controller->actionIndex();
        
        foreach ($result['bookings'] as $booking) {
            $this->assertArrayHasKey('id', $booking);
            $this->assertArrayHasKey('title', $booking);
            $this->assertArrayHasKey('start_time', $booking);
            $this->assertArrayHasKey('end_time', $booking);
            $this->assertArrayHasKey('date', $booking);
            $this->assertArrayHasKey('status', $booking);
            $this->assertArrayHasKey('organizer', $booking);
            $this->assertArrayHasKey('location', $booking);
            $this->assertArrayHasKey('description', $booking);
            $this->assertArrayHasKey('color', $booking);
        }
    }

    public function testActionIndexStatsStructure()
    {
        $result = $this->controller->actionIndex();
        
        $stats = $result['stats'];
        $this->assertArrayHasKey('total', $stats);
        $this->assertArrayHasKey('confirmed', $stats);
        $this->assertArrayHasKey('pending', $stats);
        $this->assertArrayHasKey('cancelled', $stats);
    }

    // ==================== CREATE ACTION TESTS ====================

    public function testActionCreateReturnsSuccess()
    {
        // Mock request POST data
        Yii::$app->request->expects($this->any())
            ->method('post')
            ->will($this->returnCallback(function($key, $default = null) {
                $data = [
                    'title' => 'New Meeting',
                    'start_time' => '2026-07-15T10:00:00',
                    'end_time' => '2026-07-15T11:00:00',
                    'date' => '2026-07-15',
                    'description' => 'Team meeting',
                    'location' => 'Conference Room',
                    'status' => 'confirmed',
                    'color' => '#3b82f6'
                ];
                return $data[$key] ?? $default;
            }));
        
        $result = $this->controller->actionCreate();
        
        $this->assertIsArray($result);
        $this->assertArrayHasKey('success', $result);
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('booking', $result);
        $this->assertArrayHasKey('message', $result);
    }

    public function testActionCreateBookingStructure()
    {
        Yii::$app->request->expects($this->any())
            ->method('post')
            ->will($this->returnCallback(function($key, $default = null) {
                $data = [
                    'title' => 'Test Event',
                    'start_time' => '2026-07-20T14:00:00',
                    'end_time' => '2026-07-20T15:00:00',
                    'date' => '2026-07-20',
                    'description' => 'Test description',
                    'location' => 'Test location',
                    'status' => 'pending',
                    'color' => '#f59e0b'
                ];
                return $data[$key] ?? $default;
            }));
        
        $result = $this->controller->actionCreate();
        
        $booking = $result['booking'];
        $this->assertArrayHasKey('id', $booking);
        $this->assertArrayHasKey('title', $booking);
        $this->assertArrayHasKey('start_time', $booking);
        $this->assertArrayHasKey('end_time', $booking);
        $this->assertArrayHasKey('date', $booking);
        $this->assertEquals('Test Event', $booking['title']);
    }

    public function testActionCreateWithDefaultValues()
    {
        Yii::$app->request->expects($this->any())
            ->method('post')
            ->will($this->returnCallback(function($key, $default = null) {
                // Only provide minimal data
                $data = [
                    'title' => 'Minimal Booking',
                    'start_time' => '2026-08-01T09:00:00',
                    'end_time' => '2026-08-01T10:00:00'
                ];
                return $data[$key] ?? $default;
            }));
        
        $result = $this->controller->actionCreate();
        
        $this->assertTrue($result['success']);
        $booking = $result['booking'];
        $this->assertEquals('Minimal Booking', $booking['title']);
        $this->assertEquals('New Booking', $booking['description']); // Default
        $this->assertEquals('', $booking['location']); // Default
        $this->assertEquals('confirmed', $booking['status']); // Default
        $this->assertEquals('#3b82f6', $booking['color']); // Default
    }

    // ==================== CALENDAR ACTION TESTS ====================

    public function testActionCalendarReturnsEvents()
    {
        $result = $this->controller->actionCalendar();
        
        $this->assertIsArray($result);
        $this->assertArrayHasKey('success', $result);
        $this->assertArrayHasKey('events', $result);
        $this->assertArrayHasKey('defaultView', $result);
        $this->assertArrayHasKey('header', $result);
        $this->assertTrue($result['success']);
        $this->assertIsArray($result['events']);
    }

    public function testActionCalendarEventStructure()
    {
        $result = $this->controller->actionCalendar();
        
        foreach ($result['events'] as $event) {
            $this->assertArrayHasKey('id', $event);
            $this->assertArrayHasKey('title', $event);
            $this->assertArrayHasKey('start', $event);
            $this->assertArrayHasKey('end', $event);
            $this->assertArrayHasKey('allDay', $event);
            $this->assertArrayHasKey('color', $event);
            $this->assertArrayHasKey('borderColor', $event);
            $this->assertArrayHasKey('textColor', $event);
        }
    }

    public function testActionCalendarHeaderStructure()
    {
        $result = $this->controller->actionCalendar();
        
        $header = $result['header'];
        $this->assertArrayHasKey('left', $header);
        $this->assertArrayHasKey('center', $header);
        $this->assertArrayHasKey('right', $header);
    }

    public function testActionCalendarDefaultView()
    {
        $result = $this->controller->actionCalendar();
        
        $this->assertEquals('month', $result['defaultView']);
    }

    // ==================== SLOTS ACTION TESTS ====================

    public function testActionSlotsReturnsSlots()
    {
        $result = $this->controller->actionSlots();
        
        $this->assertIsArray($result);
        $this->assertArrayHasKey('success', $result);
        $this->assertArrayHasKey('date', $result);
        $this->assertArrayHasKey('slots', $result);
        $this->assertTrue($result['success']);
        $this->assertIsArray($result['slots']);
    }

    public function testActionSlotsSlotStructure()
    {
        $result = $this->controller->actionSlots();
        
        foreach ($result['slots'] as $slot) {
            $this->assertArrayHasKey('time', $slot);
            $this->assertArrayHasKey('available', $slot);
            $this->assertArrayHasKey('booked', $slot);
            
            if ($slot['booked']) {
                $this->assertArrayHasKey('booking_id', $slot);
                $this->assertArrayHasKey('booking_title', $slot);
            }
        }
    }

    public function testActionSlotsContainsBookedAndAvailableSlots()
    {
        $result = $this->controller->actionSlots();
        
        $hasAvailable = false;
        $hasBooked = false;
        
        foreach ($result['slots'] as $slot) {
            if ($slot['available']) {
                $hasAvailable = true;
            }
            if ($slot['booked']) {
                $hasBooked = true;
            }
        }
        
        $this->assertTrue($hasAvailable, 'Should have available slots');
        $this->assertTrue($hasBooked, 'Should have booked slots');
    }

    // ==================== AVAILABILITY ACTION TESTS ====================

    public function testActionAvailabilityReturnsAvailability()
    {
        $result = $this->controller->actionAvailability('2026-07-01');
        
        $this->assertIsArray($result);
        $this->assertArrayHasKey('success', $result);
        $this->assertArrayHasKey('date', $result);
        $this->assertArrayHasKey('available', $result);
        $this->assertArrayHasKey('slots', $result);
        $this->assertArrayHasKey('unavailable', $result);
        $this->assertTrue($result['success']);
    }

    public function testActionAvailabilityDateMatchesInput()
    {
        $date = '2026-08-15';
        $result = $this->controller->actionAvailability($date);
        
        $this->assertEquals($date, $result['date']);
    }

    public function testActionAvailabilitySlotsAreArrays()
    {
        $result = $this->controller->actionAvailability('2026-09-01');
        
        $this->assertIsArray($result['slots']);
        $this->assertIsArray($result['unavailable']);
    }

    // ==================== CANCEL ACTION TESTS ====================

    public function testActionCancelReturnsSuccess()
    {
        $result = $this->controller->actionCancel(1);
        
        $this->assertIsArray($result);
        $this->assertArrayHasKey('success', $result);
        $this->assertArrayHasKey('id', $result);
        $this->assertArrayHasKey('message', $result);
        $this->assertTrue($result['success']);
        $this->assertEquals(1, $result['id']);
    }

    public function testActionCancelWithDifferentId()
    {
        $id = 5;
        $result = $this->controller->actionCancel($id);
        
        $this->assertTrue($result['success']);
        $this->assertEquals($id, $result['id']);
    }

    // ==================== RESCHEDULE ACTION TESTS ====================

    public function testActionRescheduleReturnsSuccess()
    {
        Yii::$app->request->expects($this->any())
            ->method('post')
            ->will($this->returnCallback(function($key, $default = null) {
                $data = [
                    'new_start' => '2026-07-20T14:00:00',
                    'new_end' => '2026-07-20T15:00:00'
                ];
                return $data[$key] ?? $default;
            }));
        
        $result = $this->controller->actionReschedule(1);
        
        $this->assertIsArray($result);
        $this->assertArrayHasKey('success', $result);
        $this->assertArrayHasKey('id', $result);
        $this->assertArrayHasKey('new_start', $result);
        $this->assertArrayHasKey('new_end', $result);
        $this->assertArrayHasKey('message', $result);
        $this->assertTrue($result['success']);
    }

    public function testActionRescheduleUpdatesTimes()
    {
        Yii::$app->request->expects($this->any())
            ->method('post')
            ->will($this->returnCallback(function($key, $default = null) {
                $data = [
                    'new_start' => '2026-12-25T10:00:00',
                    'new_end' => '2026-12-25T12:00:00'
                ];
                return $data[$key] ?? $default;
            }));
        
        $result = $this->controller->actionReschedule(2);
        
        $this->assertEquals('2026-12-25T10:00:00', $result['new_start']);
        $this->assertEquals('2026-12-25T12:00:00', $result['new_end']);
    }

    // ==================== BEHAVIORS TESTS ====================

    public function testBehaviorsIncludesCors()
    {
        $behaviors = $this->controller->behaviors();
        
        $this->assertArrayHasKey('cors', $behaviors);
        $this->assertEquals(\yii\filters\Cors::class, $behaviors['cors']['class']);
    }

    public function testBehaviorsDisablesAuthentication()
    {
        $behaviors = $this->controller->behaviors();
        
        $this->assertArrayNotHasKey('authenticator', $behaviors);
    }

    public function testActionsReturnsEmptyArray()
    {
        $actions = $this->controller->actions();
        
        $this->assertIsArray($actions);
        $this->assertEmpty($actions);
    }

    // ==================== MODEL CLASS TESTS ====================

    public function testModelClassIsSet()
    {
        $this->assertEquals('common\\models\\User', $this->controller->modelClass);
    }

    // ==================== EDGE CASES ====================

    public function testActionCancelWithZeroId()
    {
        $result = $this->controller->actionCancel(0);
        
        $this->assertTrue($result['success']);
        $this->assertEquals(0, $result['id']);
    }

    public function testActionAvailabilityWithEmptyDate()
    {
        $result = $this->controller->actionAvailability('');
        
        $this->assertTrue($result['success']);
        $this->assertEquals('', $result['date']);
    }

    public function testActionSlotsReturnsCorrectDate()
    {
        $result = $this->controller->actionSlots();
        
        $this->assertArrayHasKey('date', $result);
        $this->assertIsString($result['date']);
    }
}
