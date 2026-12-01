<?php
require_once "lib/bdd.php";
require_once "lib/utility.php";

//find files in order to include them easily trust me baraki
foreach (glob(__DIR__ . '/crud/*.php') as $file) {
    require_once $file;
}

$bdd = db();

get("/learners/:learnerId", function ($param) {
    $learner_id = $param['learnerId'];
});

put("/learners/:learnerId", function () {
    $_PUT = read_put();
    $user_pwd = $_PUT['password'];
});

get('/teams/:teamID', function ($param) {
    $team_id = $param['teamID'];
    $team = get_team_by_id($team_id);

    header('Content-Type: application/json; charset=utf-8');

    if (!$team) {
        http_response_code(404);
        return ['error' => 'Team not found'];
    }

    return $team;
});

header("HTTP/1.0 404");
