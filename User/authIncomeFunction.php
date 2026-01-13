<?php
// Wallet Add & Statement Add Code Starts
function incomeEntry($con, $memberId, $trnId, $incomeAmount, $statementId, $d)
{
    mysqli_query($con, "INSERT INTO meddolic_user_wallet_statement (`member_id`,`wallet_statement_id`,`deb_cr`,`amount`,`date_time`,`trn_id`) VALUES ('$memberId','$statementId',2,'$incomeAmount','$d','$trnId')");
    mysqli_query($con, "UPDATE meddolic_user_details SET wallet = wallet +'$incomeAmount' WHERE member_id='$memberId'");
}

//Wallet Add & Statement Add Code Ends//



// referral income  start here 
function releaseReferralIncome($con, $sponserId, $sponserTop, $topupFlag, $memberId, $packagePrice, $packageId, $d)
{

    $queryIncome = mysqli_query($con, "SELECT refferal_bonus FROM meddolic_config_package_list WHERE packageId='$packageId'");
    $valIncome = mysqli_fetch_assoc($queryIncome);
    $refferal_bonus = $valIncome['refferal_bonus'];
    if ($sponserTop == 1 && $topupFlag == 0) {
        $referralIncome = $refferal_bonus;
        $queryIn = mysqli_query($con, "INSERT INTO meddolic_user_sponsor_income (`memberId`,`childId`,`referralIncome`,`packagePrice`,`packageId`,`dateTime`,`releaseStatus`) VALUES ('$sponserId','$memberId','$referralIncome','$packagePrice','$packageId','$d','1')");
        $refIncomeId = $con->insert_id;
        incomeEntry($con, $sponserId, $refIncomeId, $referralIncome, 3, $d);
    }

}
// referral income End here

//level income code start
// function releaseLevelIncome($con, $topupchild, $memberId, $investAmount, $packageId, $d)
// {
//     $queryMain = mysqli_query($con, "SELECT a.sponser_id,b.topup_flag FROM meddolic_user_details a, meddolic_user_details b WHERE a.member_id='$memberId' AND a.sponser_id=b.member_id");
//     $valMain = mysqli_fetch_assoc($queryMain);
//     $parentId = $valMain['sponser_id'];
//     $topupFlag = $valMain['topup_flag'];
//     $level = 1;
//     while ($parentId && $level <= 9) {

//         if ($topupFlag == 1) {
//             // if ($topupchild == 0) {
//             $queryConfig = mysqli_query($con, "SELECT * FROM meddolic_config_level_income WHERE level='$level'");
//             $valConfig = mysqli_fetch_assoc($queryConfig);
//             $teamNeed = $valConfig['teamNeed'];
//             $directNeed = $valConfig['directNeed'];
//             $levelIncome = $valConfig['levelIcome'];

//             $queryBus = mysqli_query($con, " SELECT COUNT(child_id) FROM meddolic_user_child_ids WHERE member_id='$parentId' AND topup_status=1");
//             $valBus = mysqli_fetch_array($queryBus);
//             $totalTeam = $valBus[0];

//             $netLevelNeed = $level - 1;
//             $queryBussstt = mysqli_query($con, "SELECT COUNT(member_id) FROM meddolic_user_details WHERE sponser_id='$parentId' AND topup_flag=1 AND rewardRank<='$netLevelNeed'");
//             $valDirecttt = mysqli_fetch_array($queryBussstt);
//             $totalDirect = $valDirecttt[0];

//             $finalLevelIn = $levelIncome;
//             if ($finalLevelIn != 0 && $finalLevelIn != "" && $finalLevelIn > 0) {
//                 if ($teamNeed <= $totalTeam && $directNeed <= $totalDirect) {
//                     $queryIn = mysqli_query($con, "INSERT INTO meddolic_user_level_income (memberId,childId,levelIncome,level,packagePrice,dateTime,packageId) VALUES ('$parentId','$memberId','$finalLevelIn','$level','$investAmount','$d','$packageId')");
//                     $investInId = $con->insert_id;
//                     incomeEntry($con, $parentId, $investInId, $finalLevelIn, 1, $d);
//                 }
//             }
//         }

//         $querylevel = mysqli_query($con, "SELECT a.sponser_id,b.topup_flag FROM meddolic_user_details a, meddolic_user_details b WHERE a.member_id='$parentId' AND a.sponser_id=b.member_id");
//         $valLevel = mysqli_fetch_assoc($querylevel);
//         $parentId = $valLevel['sponser_id'];
//         $topupFlag = $valLevel['topup_flag'];
//         $level++;
//     }
// }

//level income code end


//Reward Income Code Starts
function releaseRewardIncome($con, $parentId, $rewardId, $totalBusiness, $teamNeed, $directNeed, $d)
{

    $queryConfig = mysqli_query($con, "SELECT * FROM meddolic_config_level_income WHERE level='$rewardId'");
    $valConfig = mysqli_fetch_assoc($queryConfig);
    $finalLevelIn = $valConfig['levelIcome'];

    $queryBus = mysqli_query($con, " SELECT COUNT(child_id) FROM meddolic_user_child_ids WHERE member_id='$parentId' AND topup_status=1");
    $valBus = mysqli_fetch_array($queryBus);
    $totalTeam = $valBus[0];

    $netrewardIdNeed = $rewardId - 1;
    $queryBussstt = mysqli_query($con, "SELECT COUNT(member_id) FROM meddolic_user_details WHERE sponser_id='$parentId' AND topup_flag=1 AND rewardRank<='$netrewardIdNeed'");
    $valDirecttt = mysqli_fetch_array($queryBussstt);
    $totalDirect = $valDirecttt[0];

    $queryBussstt = mysqli_query($con, "SELECT topup_flag FROM meddolic_user_details WHERE member_id='$parentId' ");
    $valDirecttt = mysqli_fetch_assoc($queryBussstt);
    $topup_flagf = $valDirecttt['topup_flag'];

    $dueDate = date('Y-m-d H:i:s', strtotime($d . ' +5 minutes'));
    //   $dueDate = date('Y-m-d H:i:s', strtotime($d . ' +10 days'));

    $queryCo = mysqli_query($con, "SELECT rewardId,teamBuss,teamNeed,directNeed,bonusPercent,rewardIncome FROM meddolic_config_reward_income WHERE rewardId='$rewardId'");
    $valCo = mysqli_fetch_assoc($queryCo);
    $totalBusiness = $valCo['teamBuss'];
    $teamNeed = $valCo['teamNeed'];
    $directNeed = $valCo['directNeed'];
    $rewardIncome = $valCo['rewardIncome'];
    $bonusPercent = $valCo['bonusPercent'];

    if ($totalTeam >= $teamNeed && $totalDirect >= $directNeed) {
        $queryMain1 = mysqli_query($con, "SELECT rewardRank FROM meddolic_user_details  WHERE member_id='$parentId' ");
        $valMain1 = mysqli_fetch_assoc($queryMain1);
        $rewardRankcheck = $valMain1['rewardRank'];
        if ($rewardRankcheck < $rewardId && $topup_flagf == 1) {
            mysqli_query($con, "UPDATE meddolic_user_reward_summary SET rewardStatus=2 WHERE memberId='$parentId' AND rewardStatus=1");
            $queryLd = mysqli_query($con, "INSERT INTO meddolic_user_reward_summary (`memberId`,`rewardId`,`totalBusiness`,`dateTime`,`dueDate`) VALUES ('$parentId','$rewardId','$totalBusiness','$d','$dueDate')");
            $dailyInId = $con->insert_id;
            $queryIn = mysqli_query($con, "INSERT INTO meddolic_user_reward_income (summaryId,memberId,rewardIncome,dateTime) VALUES ('$dailyInId','$parentId','$rewardIncome','$d')");
            $dailyInIdnn = $con->insert_id;
            incomeEntry($con, $parentId, $dailyInIdnn, $rewardIncome, 14, $d);

            $queryBussstbbt = mysqli_query($con, "SELECT COUNT(1) AS levelEntryCount FROM meddolic_user_level_income WHERE memberId='$parentId' AND level='$rewardId'");
            $valDirectttbb = mysqli_fetch_assoc($queryBussstbbt);
            $levelEntryCount = $valDirectttbb['levelEntryCount'];
            if ($levelEntryCount == 0) {
                $queryIn = mysqli_query($con, "INSERT INTO meddolic_user_level_income (memberId,levelIncome,level,packagePrice,dateTime) VALUES ('$parentId','$finalLevelIn','$rewardId',0,'$d')");
                $investInId = $con->insert_id;
                incomeEntry($con, $parentId, $investInId, $finalLevelIn, 1, $d);
            }

            mysqli_query($con, "UPDATE meddolic_user_details SET rewardRank=rewardRank+1 WHERE member_id='$parentId'");

        }
        $nextRank = $rewardId + 1;
        if ($nextRank <= 9) {
            $queryCo = mysqli_query($con, "SELECT rewardId,teamBuss,teamNeed,directNeed FROM meddolic_config_reward_income WHERE rewardId='$nextRank'");
            $valCo = mysqli_fetch_assoc($queryCo);
            $newRewardId = $valCo['rewardId'];
            $totalBusiness = $valCo['teamBuss'];
            $teamNeed = $valCo['teamNeed'];
            $directNeed = $valCo['directNeed'];
            releaseRewardIncome($con, $parentId, $newRewardId, $totalBusiness, $teamNeed, $directNeed, $d);
        }
    }
}

function relayRewardLoop($con, $memberId, $d)
{
    $queryMain = mysqli_query($con, "SELECT a.member_id,b.rewardRank FROM meddolic_user_child_ids a, meddolic_user_details b WHERE a.child_id='$memberId' AND a.member_id=b.member_id");
    while ($valMain = mysqli_fetch_assoc($queryMain)) {
        $parentId = $valMain['member_id'];
        $currentReward = $valMain['rewardRank'];
        $nextReward = $currentReward + 1;
        if ($nextReward <= 9) {
            $queryCo = mysqli_query($con, "SELECT rewardId,teamBuss,teamNeed,directNeed FROM meddolic_config_reward_income WHERE rewardId='$nextReward'");
            $valCo = mysqli_fetch_assoc($queryCo);
            $newRewardId = $valCo['rewardId'];
            $totalBusiness = $valCo['teamBuss'];
            $teamNeed = $valCo['teamNeed'];
            $directNeed = $valCo['directNeed'];
            releaseRewardIncome($con, $parentId, $newRewardId, $totalBusiness, $teamNeed, $directNeed, $d);
        }
    }
}
//Reward Income Code end