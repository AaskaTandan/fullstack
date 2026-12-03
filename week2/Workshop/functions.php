<?php

function formatDuration($weeks) {
    return $weeks === 1 ? "1 week" : $weeks . " weeks";
}

function getCoursesByLevel($Courses, $level) {
    return array_filter(
        $Courses,
        fn($course) => $course["category"]["Level"] === $level
    );
}

function getCourseSummaries($Courses) {
    return array_map(
        fn($course) => $course["title"] . " (" . $course["category"]["Length"] . ")",
        $Courses
    );
}

function getTotalWeeks($Courses) {
    return array_reduce(
        $Courses,
        fn($total, $course) => $total + (int) $course["category"]["Length"],
        0
    );
}