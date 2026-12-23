<template>
	<app-common-functions ref="appCommonFunctionsRef"></app-common-functions>
	<ul className="top-navigation">
		<li v-if="isLoggedIN && isAdminUser" ><a href="/admin/dashboard" className="navigation-items">Dashboard</a></li>
		<li v-if="isLoggedIN && currentPage != 'Dashboard'" ><Link href="/trading-league" className="navigation-items">Home</Link></li>
		<li v-if="isLoggedIN && currentPage != 'Dashboard'" ><Link href="/trading-league" className="navigation-items">Trading League</Link></li>
		<li v-if="!isLoggedIN" ><Link href="/login" className="navigation-items">Trader Login</Link></li>
		<li v-if="isLoggedIN" ><a href="#" className="navigation-items" @click="tradingLeagueLogoutSubmitFunc">Logout</a></li>
	</ul>
</template>
<script>
let pageObj, appCommonFunctionsRef;
import AppCommonFunctions from "../components/AppCommonFunctions.vue";
import { usePage, Link , router} from "@inertiajs/vue3";
import { Inertia } from '@inertiajs/inertia';
import {ref, computed} from "vue";

export default {
    components: {
		router,
        Link,
		AppCommonFunctions
    },
	setup(){
		appCommonFunctionsRef = ref(null);
		pageObj = usePage();
		
		return {
			appCommonFunctionsRef
		}		
	},
	props: [
		'isLoggedIN',
		'isAdminUser'
	],		
	data(){
		return {
			isLoggedINStatus: false,
			currentPage: 'Home'
		}
	},	
    name: "AppLoginLogout",
	methods: {
		async tradingLeagueLogoutSubmitFunc(){
			var responseData = await appCommonFunctionsRef.value.tradingLeagueLogoutFunc();
			
			if(
				typeof responseData.success !== 'undefined' &&
				responseData.success == 1
			){
				this.isLoggedINStatus = false;
				this.$emit('isLoggedIn', this.isLoggedINStatus);
				
				router.visit('/login', {
					method: 'get',
					data: {}
				});
			}
			else{
				router.visit('/login', {
					method: 'get',
					data: {}
				});			
			}
		}	
    }
}
</script>