<?php

function get_team_by_id($team_id)
{
    global $bdd;

    $team_id = (int) $team_id;

    $sql = "SELECT id, name, coin FROM Team WHERE id = $team_id";
    $res = mysqli_query($bdd, $sql);
    $team = mysqli_fetch_assoc($res);

    if (!$team) {
        return null;
    }

    $team['id'] = (int) $team['id'];
    $team['coin'] = (int) $team['coin'];

    // Learners récupérés depuis la table user via team_id
    $learners = [];
    $sql_users = "SELECT id, nom, prenom, email, state_id, team_id, skill_name FROM User WHERE team_id = $team_id";
    $res_users = mysqli_query($bdd, $sql_users);

    while ($u = mysqli_fetch_assoc($res_users)) {
        $skills = [];
        if (!empty($u['skill_name'])) {
            $skill_name = mysqli_real_escape_string($bdd, $u['skill_name']);
            $sql_skill = "SELECT name, color, level, icon FROM Skill WHERE name = '$skill_name'";
            $res_skill = mysqli_query($bdd, $sql_skill);
            $s = mysqli_fetch_assoc($res_skill);

            if ($s) {
                $skills[] = [
                    'name'  => $s['name'],
                    'color' => $s['color'],
                    'level' => (int) $s['level'],
                    'icon'  => $s['icon'],
                ];
            }
        }

        $learners[] = [
            'id'        => (int) $u['id'],
            'firstName' => $u['prenom'],
            'lastName'  => $u['nom'],
            'email'     => $u['email'],
            'team'      => (int) $u['team_id'],
            'state'     => (int) $u['state_id'],
            'skills'    => $skills,
            'marks'     => [],
        ];
    }

    $team['learners'] = $learners;
    $team['sessions'] = [];

    return [$team];
}

?>