<template>
	<app-common-functions ref="appCommonFunctionsRef"></app-common-functions>
	
	<section className="main-logo-sec">
		<div className="main-logo">
			<div className="container">
				<app-header :isLoggedIN="isLoggedIN" :isAdminUser="isAdminUser"></app-header>
			</div>
		</div>
	</section>

	<section>
		<div className="wrapper">
			<div id="formContent">
				<app-login-form :isLoggedIN="isLoggedIN"></app-login-form>
			</div>
		</div>
	</section>
</template>

<script>
let mainObj, appCommonFunctionsRef;
import AppCommonFunctions from "../components/AppCommonFunctions.vue";
import AppHeader from "../components/AppHeader.vue";
import AppLoginForm from "../components/AppLoginForm.vue";
import { Inertia } from '@inertiajs/inertia';
import { usePage, Link, router } from "@inertiajs/vue3";
import {ref} from "vue";
import { useRouter } from 'vue-router';

export default {
    name: "Home",
    components: {
		router,
        Link,
		AppHeader,
		AppCommonFunctions,
		AppLoginForm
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
			}
		}, 10);
		
		return {
			appCommonFunctionsRef
		}			
	},
	methods: {
		handleUserTradingAccounts(){
		}
	},
	data(){
		return {
			isLoggedIN: false,
			isAdminUser: false
		}
	},		
    created() {
		mainObj = this;
		document.title = "Trading League TOTs Login";
    }
}
</script>