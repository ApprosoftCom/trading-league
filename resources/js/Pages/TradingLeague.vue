<template>
	<app-common-functions @tradingLeagueUserSessionFunc="handleTradingLeagueUserSession" ref="appCommonFunctionsRef"></app-common-functions>
	
	<section className="main-logo-sec">
		<div className="main-logo">
			<div className="container">
				<app-header :isLoggedIN="isLoggedIN" :isAdminUser="isAdminUser"></app-header>
			</div>
		</div>
	</section>

	<section v-if="isLoggedIN">
		<div className="wrapper">
		   <div class="main">
				<div class="inner-main">
					<section class="banner-section">
						<div class="triangle">
							<div class="desc">
								<div></div>
								<div class="heading">
									<h1>Trading Leagues</h1>
									<p>Level Up Your Trading!</p>
								</div>
							</div>
						</div>
						<div class="badge-img">
							<img src="../../images/badge.jpg">
						</div>
					</section>

					<section class="table-section">
						<div class="flex1">
							<div class="weekly-sec">
								<h1 class="result">Weekely Results</h1>
								<div class="inner-sec">
									<div class="deep-inner">
										<h1 class="pips">PIPS Earned :</h1>
										<p class="weekly">WEEKELY | AT LEVEL | LIFETIME | </p>
									</div>
									<h1 class="total">{{totalPipswon}}</h1>
								</div>
						   </div>

							<div class="table-wrapper">
								<table>
									<thead>
										<tr>
											<th></th>
											<th>Mon.</th>
											<th>Tues.</th>
											<th>Wed.</th>
											<th>Thur.</th>
											<th>Fri.</th>
										</tr>
									</thead>
									<tbody>
										<tr>
											<th>Total Pips Earned:</th>
											<td>{{totalPipsMonday}}</td>
											<td>{{totalPipsTuesday}}</td>
											<td>{{totalPipsWednesday}}</td>
											<td>{{totalPipsThursday}}</td>
											<td>{{totalPipsFriday}}</td>
										</tr>
										<tr>
											<th>Biggest Pip Gain on a Trade:</th>
											<td>10</td>
											<td>3</td>
											<td></td>
											<td></td>
											<td></td>
										</tr>
										<tr>
											<th>Best ROI:</th>
											<td>3</td>
											<td><img class="star" src="../../images/star.png"></td>
											<td></td>
											<td></td>
											<td></td>
										</tr>
										<tr>
											<th>Expectancy:</th>
											<td>{{expectancyStats}} <img class="star" src="../../images/star.png"></td>
											<td><img class="star" src="../../images/star.png"></td>
											<td></td>
											<td></td>
											<td></td>
										</tr>
										<tr>
											<th>Most Wins:</th>
											<td>{{tradesWon}}</td>
											<td></td>
											<td></td>
											<td></td>
											<td></td>
										</tr>
										<tr>
											<th>Fewest Losses:</th>
											<td>{{tradesLostMonday}}</td>
											<td>{{tradesLostTuesday}}</td>
											<td>{{tradesLostWednesday}}</td>
											<td>{{tradesLostThursday}}</td>
											<td>{{tradesLostFriday}}</td>
										</tr>
										<tr>
											<th>Average Winning Trade:</th>
											<td>{{tradesWonMonday}}</td>
											<td>{{tradesWonTuesday}}</td>
											<td>{{tradesWonWednesday}}</td>
											<td>{{tradesWonThursday}}</td>
											<td>{{tradesWonFriday}}</td>
										</tr>
										<tr>
											<th>Smallest drawdown:</th>
											<td>2</td>
											<td>4</td>
											<td></td>
											<td></td>
											<td></td>
										</tr>
										<tr>
											<th>Sharpe Ratio:</th>
											<td>4</td>
											<td>2</td>
											<td></td>
											<td></td>
											<td></td>
										</tr>
										<tr>
											<td></td>
											<td></td>
											<td></td>
											<td></td>
											<td></td>
											<td></td>
										</tr>
										<tr>
											<th>Results:</th>
											<td>4th Place</td>
											<td><img class="star" src="../../images/star.png"></td>
											<td></td>
											<td></td>
											<td></td>
										</tr>
									</tbody>
								</table>
							</div>
						</div>
					</section>

					<section class="reward-sec">
						 <div class="reward">
								<div class="flx1">
									<h1>This Weeks Rewards:</h1>
								</div>
								<div class="flx2">
									<p><b>1st Place:</b> $500, <b>2nd Place:</b> $250, <b>3rd Place:</b> $100</br>
									<b>Top 20th Percentile:</b> 1000 SC (Street Cred)</p>
								</div>
						 </div>
						 <div class="sec-2">
							<div class="box-container" id="boxContainer">
								<div class="wrapper">
									<div class="barchart">
										<div class="line"></div>
									</div>
									<div class="box"><h1>1</h1></div>
								</div>
								<div class="wrapper">
									<div class="barchart">
										<div class="line"></div>
									</div>
									<div class="box"><h1>2</h1></div>
								</div>
								<div class="wrapper">
									<div class="barchart">
										<div class="line"></div>
									</div>
									<div class="box"><h1>3</h1></div>
								</div>
								<div class="wrapper">
									<div class="barchart">
										<div class="line"></div>
									</div>
									<div class="box"><h1>4</h1></div>
								</div>
								<div class="wrapper">
									<div class="barchart">
										<div class="line"></div>
									</div>
									<div class="box"><h1>5</h1></div>
								</div>
								<div class="wrapper">
									<div class="barchart">
										<div class="line"></div>
									</div>
									<div class="box"><h1>6</h1></div>
								</div>
								<div class="wrapper">
									<div class="barchart">
										<div class="line"></div>
									</div>
									<div class="box"><h1>7</h1></div>
								</div>
								<div class="wrapper">
									<div class="barchart">
										<div class="line"></div>
									</div>
									<div class="box"><h1>8</h1></div>
								</div>
							</div>   

							<div class="levels">
								<div class="i1st">
									<h2>Your Level</h2>
									<p>Level 4</p>
								</div>
								<div class="i1st">
									<h2>Your Rank</h2>
									<p>3rd Place</p>  
								</div>
								<div class="i1st">
									<h2>Your Position</h2>
									<p>Top 20th Percentile</p> 
								</div>
								<div class="i1st">
									<h2>Total Traders</h2>
									<p>57</p> 
								</div>
							</div>
						</div>
					</section>
				</div>            
			</div>
		</div>
	</section>
	<section v-if="!isLoggedIN">
		<div className="wrapper">
			<div className="trading-league-row error-wrapper">
				<app-status-messages :messageType="messageType" :messageText="messageText" ></app-status-messages>
			</div>
		</div>
	</section>
</template>

<script>
let mainObj, appCommonFunctionsRef;
import AppCommonFunctions from "../components/AppCommonFunctions.vue";
import AppStatusMessages from "../components/AppStatusMessages.vue";
import AppHeader from "../components/AppHeader.vue";
import { usePage, Link, router } from "@inertiajs/vue3";
import {ref} from "vue";
import { useRouter } from 'vue-router';

export default {
    name: "Trading League",
    components: {
		router,
        Link,
		AppHeader,
		AppCommonFunctions,
		AppStatusMessages
    },	
	data(){
        return {
			isLoggedIN: false,
			isAdminUser: false,
			messageType: 'alert-danger',
			messageText: 'Please login to access this page!',	
			totalPipswon: 0,
			totalPipsSunday: 0,
			totalPipsMonday: 0,
			totalPipsTuesday: 0,
			totalPipsWednesday: 0,
			totalPipsThursday: 0,
			totalPipsFriday: 0,
			expectancyStats: 0,
			tradesWon: 0,
			tradesLostSunday: 0,
			tradesLostMonday: 0,
			tradesLostTuesday: 0,
			tradesLostWednesday: 0,
			tradesLostThursday: 0,
			tradesLostFriday: 0,			
			tradesWonSunday: 0,
			tradesWonMonday: 0,
			tradesWonTuesday: 0,
			tradesWonWednesday: 0,
			tradesWonThursday: 0,
			tradesWonFriday: 0,
		};
	},	
	setup() {
		appCommonFunctionsRef = ref(null);
		
		setTimeout(async function(){
			var responseData = await appCommonFunctionsRef.value.tradingLeagueUserSessionFunc();			
			
			if(
				typeof responseData !== 'undefined' && 
				typeof responseData.userObj !== 'undefined'
			){
				mainObj.isLoggedIN = true;
				if(typeof responseData.userObj.user_type !== undefined && responseData.userObj.user_type == 'administrator') mainObj.isAdminUser = true;
				
				var weeklyChallengeStats = (typeof responseData.userObj.dashmin_id !== 'undefined') ? await appCommonFunctionsRef.value.getUserWeeklyChallengeStatsFunc(responseData.userObj.dashmin_id) : [];

				if(
					typeof weeklyChallengeStats.Args !== 'undefined' &&
					typeof weeklyChallengeStats.Args.InfinityChallengeStatsRecordResponse !== 'undefined'
				){
					weeklyChallengeStats = weeklyChallengeStats.Args.InfinityChallengeStatsRecordResponse;

					if(typeof weeklyChallengeStats.pipswon !== 'undefined') mainObj.totalPipswon = weeklyChallengeStats.pipswon;
					
					if(typeof weeklyChallengeStats.pipstotalSunday !== 'undefined') mainObj.totalPipsSunday = weeklyChallengeStats.pipstotalSunday;
					if(typeof weeklyChallengeStats.pipstotalMonday !== 'undefined') mainObj.totalPipsMonday = weeklyChallengeStats.pipstotalMonday;
					if(typeof weeklyChallengeStats.pipstotalTuesday !== 'undefined') mainObj.totalPipsTuesday = weeklyChallengeStats.pipstotalTuesday;
					if(typeof weeklyChallengeStats.pipstotalWednesday !== 'undefined') mainObj.totalPipsWednesday = weeklyChallengeStats.pipstotalWednesday;
					if(typeof weeklyChallengeStats.pipstotalThursday !== 'undefined') mainObj.totalPipsThursday = weeklyChallengeStats.pipstotalThursday;
					if(typeof weeklyChallengeStats.pipstotalFriday !== 'undefined') mainObj.totalPipsFriday = weeklyChallengeStats.pipstotalFriday;					
					
					
					if(typeof weeklyChallengeStats.expectancy !== 'undefined') mainObj.expectancyStats = weeklyChallengeStats.expectancy;
					
					if(typeof weeklyChallengeStats.tradeswon !== 'undefined') mainObj.tradesWon = weeklyChallengeStats.tradeswon;
					
					if(typeof weeklyChallengeStats.tradeslostSunday !== 'undefined') mainObj.tradesLostSunday = weeklyChallengeStats.tradeslostSunday;
					if(typeof weeklyChallengeStats.tradeslostMonday !== 'undefined') mainObj.tradesLostMonday = weeklyChallengeStats.tradeslostMonday;
					if(typeof weeklyChallengeStats.tradeslostTuesday !== 'undefined') mainObj.tradesLostTuesday = weeklyChallengeStats.tradeslostTuesday;
					if(typeof weeklyChallengeStats.tradeslostWednesday !== 'undefined') mainObj.tradesLostWednesday = weeklyChallengeStats.tradeslostWednesday;
					if(typeof weeklyChallengeStats.tradeslostThursday !== 'undefined') mainObj.tradesLostThursday = weeklyChallengeStats.tradeslostThursday;
					if(typeof weeklyChallengeStats.tradeslostFriday !== 'undefined') mainObj.tradesLostFriday = weeklyChallengeStats.tradeslostFriday;					
					
					if(typeof weeklyChallengeStats.tradeswonSunday !== 'undefined') mainObj.tradesWonSunday = weeklyChallengeStats.tradeswonSunday;
					if(typeof weeklyChallengeStats.tradeswonMonday !== 'undefined') mainObj.tradesWonMonday = weeklyChallengeStats.tradeswonMonday;
					if(typeof weeklyChallengeStats.tradeswonTuesday !== 'undefined') mainObj.tradesWonTuesday = weeklyChallengeStats.tradeswonTuesday;
					if(typeof weeklyChallengeStats.tradeswonWednesday !== 'undefined') mainObj.tradesWonWednesday = weeklyChallengeStats.tradeswonWednesday;
					if(typeof weeklyChallengeStats.tradeswonThursday !== 'undefined') mainObj.tradesWonThursday = weeklyChallengeStats.tradeswonThursday;
					if(typeof weeklyChallengeStats.tradeswonFriday !== 'undefined') mainObj.tradesWonFriday = weeklyChallengeStats.tradeswonFriday;
				}
			}			
		
			setTimeout(async function(){
				var boxNumberToShow = 4;
				var barcharts = document.querySelectorAll(".barchart");
				
				barcharts.forEach(function (barchart) {
					barchart.classList.remove("active");
				});

				var specificWrapper = document.querySelector("#boxContainer .wrapper:nth-child(" + boxNumberToShow + ")");
				if (specificWrapper) {
					var specificBarchart = specificWrapper.querySelector(".barchart");
					if (specificBarchart) {
						specificBarchart.classList.add("active");
					}
				}		
			}, 500);
		}, 10);	
		
		return {
			appCommonFunctionsRef
		}			
	},
	methods: {
		handleUserTradingAccounts(){
		}
	},
    created() {
		mainObj = this;
		document.title = "Trading League TOTs Dashboard";
    }
}
</script>
<style>
	@import "../../css/trading-league.css";
	.trading-league-row.error-wrapper .alert{
		width: 100%;
		margin-top: 20px;
		margin-bottom: 20px;
	}	
</style>