<?php

// functions for week 2

// 1 week or 6 weeks
function formatDuration($weeks) {
  return $weeks === 1 ? "1 week" : $weeks . " weeks";
}

// only the courses of one level
function getCoursesByLevel($courses, $level) {
  return array_filter(
    $courses,
    fn($course) => $course["category"]["Level"] === $level
  );
}

// title and weeks of every course
function getCourseSummaries($courses) {
  return array_map(
    fn($course) => $course["title"] . " (" . formatDuration($course["category"]["Length"]) . ")",
    $courses
  );
}

// all the weeks added together
function getTotalWeeks($courses) {
  return array_reduce(
    $courses,
    fn($total, $course) => $total + $course["category"]["Length"],
    0
  );
}