<template>
</template>
<script>
let mainObj;
import { usePage, Link } from "@inertiajs/vue3";
import { computed } from "vue";
import axios from 'axios';
import { MD5 } from 'crypto-js';

export default {
    components: {
        Link
    },
    data() {
        return {
            isLoggedIN: false,
            dashminID: 0,
            userEmail: '',
        }
    },
    props: [],
    name: "AppCommonFunctions",
    created() {
		mainObj = this;
    },
    methods: {
		async tradingLeagueLoginFunc(userName, userPassword) {		
			return new Promise(async(resolve) => {
				await axios.post('/api/trading-league-login', {
					userName: userName,
					userPassword: userPassword,
				})
				.then(response => {
					resolve((typeof response !== 'undefined' && typeof response.data !== 'undefined') ? response.data : 'nouserfound');
				})
				.catch(error => {
					resolve('Error fetching user: '+error);
				});
			});
		},
        async tradingLeagueUserSessionFunc(userID=0) {
  			return new Promise(async(resolve) => {
				await axios.get('/api/trading-league-user-session', {
					params: {
						userID: userID
					}
				})
				.then(response => {
					resolve((typeof response !== 'undefined' && typeof response.data !== 'undefined') ? response.data : 'nouserfound');
				})
				.catch(error => {
					resolve('Error fetching user: '+error);
				});
			});          
        },
		async getUserWeeklyChallengeStatsFunc(dashminID=0){
			if(dashminID){
				return new Promise(async(resolve) => {
					var xhttp = new XMLHttpRequest();
					xhttp.onreadystatechange = async function() {
						if(xhttp.readyState == XMLHttpRequest.DONE){
							let responseText = xhttp.responseText;
							
							if(responseText.indexOf("InfinityChallengeStatsRecordResponse") >= 0){
								responseText = responseText.replace("^", "");
								responseText = JSON.parse(responseText);
								resolve(responseText)
							}
							else resolve("No Data Found!");
						}
					}

					xhttp.open("POST", 'https://apiaryfund.net/apiaryMigration/aos2-mh-dashboard-calls?dashminid='+dashminID+'&type=Weekly%20Challenge%20User%20Stats');
					xhttp.setRequestHeader("Accept", "application/json");
					xhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
					xhttp.setRequestHeader("Authorization", "!Derpy@Potato!");
					xhttp.send();
				});    			
			}
		},
		async tradingLeagueLogoutFunc() {
			return new Promise(async(resolve) => {
				await axios.post('/api/trading-league-logout')
				.then(response => {
					resolve((typeof response !== 'undefined' && typeof response.data !== 'undefined') ? response.data : 'nouserfound');
				})
				.catch(error => {
					resolve('Error fetching user: '+error);
				});
			});	
		}
    },
    setup() {
    }
}
</script>