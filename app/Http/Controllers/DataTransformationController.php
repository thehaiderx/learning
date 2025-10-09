<?php

namespace App\Http\Controllers;

class DataTransformationController extends Controller
{
    public function transform()
    {
        $users = collect([
            [
                'id' => 1,
                'name' => 'Haider',
                'orders' => [
                    ['order_id' => 101, 'amount' => 200, 'status' => 'Completed', 'date' => '2024-03-01'],
                    ['order_id' => 102, 'amount' => 300, 'status' => 'Completed', 'date' => '2024-03-05'],
                    ['order_id' => 103, 'amount' => 150, 'status' => 'Pending', 'date' => '2024-04-01'],
                ],
            ],
            [
                'id' => 2,
                'name' => 'Ali',
                'orders' => [
                    ['order_id' => 104, 'amount' => 500, 'status' => 'Completed', 'date' => '2024-03-10'],
                    ['order_id' => 105, 'amount' => 300, 'status' => 'Completed', 'date' => '2024-03-15'],
                    ['order_id' => 106, 'amount' => 250, 'status' => 'Completed', 'date' => '2024-04-05'],
                    ['order_id' => 107, 'amount' => 100, 'status' => 'Completed', 'date' => '2024-04-10'],
                ],
            ],
            [
                'id' => 3,
                'name' => 'Ahmed',
                'orders' => [],
            ],
        ]);

        $transformedData = $users->map(function ($user) {
            return [
                'user_id' => $user['id'],
                'name' => $user['name'],
                'monthly_orders' => $user['orders'],
            ];
        });

        return $transformedData;
    }

    public function transformOne()
    {
        $data = [
            [
                'department' => 'Doctor',
                'subdepartments' => [
                    [
                        'name' => 'Generalist',
                        'rooms' => [
                            [
                                'name' => 'Room 1',
                                'user_room' => [
                                    ['id' => 1, 'name' => 'Alice Johnson'],
                                    ['id' => 2, 'name' => 'Bob Smith'],
                                ],
                            ],
                            [
                                'name' => 'Room 2',
                                'user_room' => [
                                    ['id' => 3, 'name' => 'Charlie Brown'],
                                ],
                            ],
                        ],
                    ],
                    [
                        'name' => 'Generalist 2',
                        'rooms' => [
                            [
                                'name' => 'Room 11',
                                'user_room' => [
                                    ['id' => 1, 'name' => 'Alice Johnson'],
                                    ['id' => 2, 'name' => 'Bob Smith'],
                                ],
                            ],
                            [
                                'name' => 'Room 12',
                                'user_room' => [
                                    ['id' => 3, 'name' => 'Charlie Brown'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ];

        $transformedData = collect($data);
        $transformedData = $transformedData[0]['subdepartments'];

        return $transformedData;
    }
}
