
<?php

// Format the course duration
function formatDuration($weeks) {
    if ($weeks == 1) {
        return "1 week";
    } else {
        return $weeks . " weeks";
    }
}

// courses level
function getCoursesByLevel($courses, $level) {
    return array_filter($courses, function($course) use ($level) {
        return $course["category"]["Level"] === $level;
    });
}

//  course summaries
function getCourseSummaries($courses) {
    return array_map(function($course) {
        $length = (int) $course["category"]["Length"];

        return $course["title"] . " (" . formatDuration($length) . ")";
    }, $courses);
}

//Calculation for total course time 
function getTotalWeeks($courses) {
    return array_reduce($courses, function($total, $course) {
        return $total + (int) $course["category"]["Length"];
    }, 0);
}

?>
