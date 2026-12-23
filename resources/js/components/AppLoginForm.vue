<template>
	<app-common-functions @tradingLeagueUserSessionFunc="handleTradingLeagueUserSession" ref="appCommonFunctionsRef"></app-common-functions>
	<app-ajax-loader :isShow="isShow" :loaderText="loaderText" :additionalClasses="additionalClasses" ></app-ajax-loader>
	
	<div id="formContentfields">
		<div className="form-heading" v-if="!isLoggedIN">Login</div>
		<form action="trading-league-login" v-if="!isLoggedIN" @submit.prevent="tradingLeagueLoginSubmitFunc">			
			<div className="status-message" ref="scrollToElement">
				<app-status-messages :messageType="messageType" :messageText="messageText" ></app-status-messages>
			</div>
			<input type="text" id="email" className="fadeIn second" v-model="email" name="login" placeholder="Email/Username">
			<input type="password" id="password" className="fadeIn third" v-model="password" name="login" placeholder="Password">
			<input type="submit" value="Login" className="default-button cust-login-btn" />
		</form>
		<a href="#" className="trading-league-logout" v-if="isLoggedIN" @click="tradingLeagueLogoutSubmitFunc">Logout</a>
	</div>	
</template>
<script>
let mainObj, appCommonFunctionsRef;
import AppAjaxLoader from "../components/AppAjaxLoader.vue";
import AppStatusMessages from "../components/AppStatusMessages.vue";
import AppCommonFunctions from "../components/AppCommonFunctions.vue";
import { usePage, Link, router } from "@inertiajs/vue3";
import { useRouter } from 'vue-router';
import {ref, computed} from "vue";
import { Inertia } from '@inertiajs/inertia';


export default {
    components: {
		router,
        Link,
		AppStatusMessages,
		AppCommonFunctions
    },		
    setup() {
		appCommonFunctionsRef = ref(null);
		
		return {
			appCommonFunctionsRef
		}	
    },	
	props: [
		'isShow',
		'loaderText',
		'isLoggedIN',
		'additionalClasses'
	],
    name: "AppLoginForm",
    created() {
		mainObj = this;
    },	
	data(){
		return {
			email: '',
			password: '',
			isShow: false,
			isLoggedINStatus: false,
			loaderText: 'Please wait...',			
			additionalClasses: 'ajax-overlay',			
            dashminID: 0,
            userEmail: '',			
			messageType: this.messageType,
			messageText: this.messageText
		}
	},	
	methods: {
		async tradingLeagueLoginSubmitFunc(){
			var errorMessage = '';
			mainObj.messageText = mainObj.messageType =  '';

			if(mainObj.email == "") errorMessage += 'Please provide email!<br>';
			if(mainObj.password == "") errorMessage += 'Please provide password!<br>';
			if(errorMessage != ''){
				mainObj.messageType =  'alert-danger';
				mainObj.messageText = errorMessage;
				mainObj.$refs.scrollToElement?.scrollIntoView({ behavior: 'smooth' });
			}
			else{
				mainObj.isShow = true;

				var responseData = await appCommonFunctionsRef.value.tradingLeagueLoginFunc(mainObj.email, mainObj.password);
				responseData = (typeof responseData !== 'undefined') ? responseData : "";
				
				if(
					typeof responseData.error !== 'undefined' ||
					(
						typeof responseData.message === 'undefined' &&
						responseData.indexOf('nouserfound') >= 0
					)
				){
					mainObj.messageType =  'alert-danger';
					mainObj.messageText = responseData.error;
					mainObj.$refs.scrollToElement?.scrollIntoView({ behavior: 'smooth' });				
				}
				else{
					mainObj.messageType =  'alert-success';
					mainObj.messageText = (typeof responseData.message !== 'undefined') ? responseData.message : '';		
					mainObj.isLoggedINStatus = true;

					this.$emit('isLoggedIn', mainObj.isLoggedINStatus);
					router.visit('/trading-league', {
						method: 'get',
						data: {}
					});
				}
			}				
		},
		async tradingLeagueLogoutSubmitFunc(){
			var responseData = await appCommonFunctionsRef.value.tradingLeagueLogoutFunc();
			
			if(
				typeof responseData.success !== 'undefined' &&
				responseData.success == 1
			){
				mainObj.isLoggedINStatus = false;
				this.$emit('isLoggedIn', mainObj.isLoggedINStatus);
				
				router.visit('/login', {
					method: 'get',
					data: {}
				});				
			}
		}
	}
}
</script>