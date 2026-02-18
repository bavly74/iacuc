<?php

namespace App\Imports;

use Illuminate\Support\Arr;
use Maatwebsite\Excel\Concerns\ToArray;
use Maatwebsite\Excel\Concerns\WithStartRow;

class Result implements ToArray, WithStartRow
{
    public $courses = [];

    public $data = [];

    function array(array $row) {
        $courses = $row[0];

        foreach (array_slice($courses, 2) as $course) {
            if ($course) {
                if (!Arr::exists($this->courses, $course)) {
                    $this->courses[] = $course;
                }
            }
        }

        foreach (array_slice($row, 2) as $index) {

            $stuData = array_slice($index, 2);

            $serializedData = [];

            foreach ($stuData as $key => $record) {
                if ($key % 2 == 0 && count($stuData) != $key + 1) {
                    $serializedData[] = (object) [
                        'grade' => "$record",
                        'general_grade' => "{$stuData[$key + 1]}",
                        'status' => $stuData[count($stuData) - 1],
                    ];
                }
            }
            foreach ($serializedData as $key => $value) {
                if ($index[0]) {
                    if ($key + 1 != count($serializedData)) {
                        $this->data[$index[0]]['grades'][] = (object) [
                            'grade' => $value->grade,
                            'general_grade' => $value->general_grade,
                            'crs_name' => $this->courses[$key],
                        ];
                    } else {
                        $this->data[$index[0]]['c_grade'] = (object) $serializedData[count($serializedData) - 1];
                        $this->data[$index[0]]['status'] = $value->status;
                        $this->data[$index[0]]['stu_name'] = $index[1];
                    }
                }
            }

        }

    }

    public function startRow(): int
    {
        return 1;
    }

    public function getResults($seatNo)
    {
        if (Arr::exists($this->data, $seatNo)) {
            return $this->data[$seatNo];
        } else {
            return 404;
        }
    }
}
