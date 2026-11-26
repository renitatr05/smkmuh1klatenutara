<?php
function dateDiffer($date, $withDay = true)
{
    $now  = new DateTime();
    $post = new DateTime($date);
    $diff = $now->diff($post)->days;

    return $withDay ? $diff : $post->format('d M Y');
}
