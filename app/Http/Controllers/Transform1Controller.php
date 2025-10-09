<?php

namespace App\Http\Controllers;

class Transform1Controller extends Controller
{
    public function transform1()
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
