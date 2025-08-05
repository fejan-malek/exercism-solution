<?php

class AnnalynsInfiltration
{
    public function canFastAttack(bool $is_knight_awake): bool
    {
        return $is_knight_awake ? false: true;
    }

    public function canSpy(
        bool $is_knight_awake,
        bool $is_archer_awake,
        bool $is_prisoner_awake
    ):bool {

        if($is_knight_awake || $is_archer_awake || $is_prisoner_awake){
            return true;
        }
        return false;
        
    }

    public function canSignal(
        bool $is_archer_awake,
        bool $is_prisoner_awake
    ):bool {
        if(!$is_archer_awake && $is_prisoner_awake){
            return true;
        }
        return false;
    }

    public function canLiberate(
        bool$is_knight_awake,
        bool $is_archer_awake,
        bool $is_prisoner_awake,
        bool $is_dog_present
    ):bool {
        if(!$is_archer_awake && $is_dog_present){
            return true;
        } elseif(!$is_dog_present && $is_prisoner_awake && !$is_knight_awake && !$is_archer_awake){
                return true;
            }else {
            return false;
        }
    }
}
