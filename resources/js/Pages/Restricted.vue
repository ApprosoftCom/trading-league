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
			<div className="trading-league-row error-wrapper" v-if="hasErrors">
				<app-status-messages :messageType="messageType" :messageText="errors.error" ></app-status-messages>
			</div>
		</div>
	</section>
</template>

<script>
let mainObj, appCommonFunctionsRef;
import AppCommonFunctions from "../components/AppCommonFunctions.vue";
import AppHeader from "../components/AppHeader.vue";
import AppStatusMessages from "../components/AppStatusMessages.vue";
import { Inertia } from '@inertiajs/inertia';
import { usePage, Link, router } from "@inertiajs/vue3";
import {ref} from "vue";
import { useRouter } from 'vue-router';

export default {
    name: "Restricted",
    components: {
		router,
        Link,
		AppHeader,
		AppCommonFunctions,
		AppStatusMessages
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
	},
	data(){
		return {
			isLoggedIN: false,
			isAdminUser: false,
			messageType: 'alert-danger',
			messageText: 'You do not have access to this page.'
		}
	},		
	computed: {
		errors() {
			return this.$page.props.errors || {};
		},
		hasErrors() {
			return Object.keys(this.errors).length > 0;
		}
	},	
    created() {
		mainObj = this;
		document.title = "Trading League Restricted Access";
    }
}
</script>
<style scoped>
.trading-league-row.error-wrapper .alert{
	width: 100%;
	margin-top: 20px;
	margin-bottom: 20px;
}
</style>