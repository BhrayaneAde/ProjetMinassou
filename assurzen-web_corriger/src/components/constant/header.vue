<template>
  <!-- Header Area Start -->
	<div class="header__area">
		<!-- Top Bar Start -->
		<div class="top__bar">
			<div class="container">
				<div class="top__bar-wrapper">
					<div class="row">
						<div class="col-xl-7 col-md-9">
							<div class="top__bar-left">
								<a href="mailto:enterprise@itsmbenin.com"> <i class="fas fa-envelope"></i> enterprise@itsmbenin.com </a>
								<a href="https://www.google.com/maps"> <i class="fas fa-map-marker-alt"></i> Cotonou, Bénin </a>
							</div>
						</div>
						<!-- <div class="col-xl-5 col-md-3">
							<div class="top__bar-right"> <a href="https://facebook.com" target="_blank"><i class="fab fa-facebook-f"></i></a> <a href="https://x.com" target="_blank"><i class="fa-brands fa-x-twitter"></i></a> <a href="https://behance.net" target="_blank"><i class="fab fa-behance"></i></a> <a href="https://linkedin.com" target="_blank"><i class="fab fa-linkedin-in"></i></a> </div>
						</div> -->
					</div>
				</div>
			</div>
		</div>
		<!-- Top Bar End -->
		<div class="header__sticky">
			<div class="container">
				<div class="header__area-menubar">
					<div class="header__area-menubar-left">
						<div class="header__area-menubar-left-logo">
							<RouterLink to="/"><h3>AssurZen</h3></RouterLink>
						</div>
					</div>
					<div class="header__area-menubar-center">
						<div class="header__area-menubar-center-menu menu-responsive">
							<ul id="mobilemenu">
								<li class="menu-item-has-children"> 
									<RouterLink to="/">Accueil </RouterLink>
								</li>
								<li class="menu-item-has-children"> 
									<a href="#about">A propos </a>
								</li>
								<li class="menu-item-has-children"> 
									<a href="#garantie">Nos Garantie </a>
								</li>
								<li class="menu-item-has-children"> 
									<a href="#application">Application</a>
								</li>
							</ul>
						</div>
					</div>
					<div class="header__area-menubar-right">
						<div class="header__area-menubar-right-box btn-mobile-hidden">
							<div class="header__area-menubar-right-box-search ">
                                <div class="search" v-if="!currentUser || !currentUser.id"> 
                                    <RouterLink to="/login" class="btn-one">Connexion/Inscription</RouterLink> 
                                </div>
                                <div class="search d-flex gap-2" v-else> 
                                    <RouterLink to="/assurance" class="btn-one">Mon espace</RouterLink>
                                    <button @click="LogoutFunction" class="btn-one">Déconnexion</button> 
                                </div>
                            </div>
							
						</div>
						<div class="responsive-menu_popup-icon  sidebar-menu-show-hide" @click="toggleMenu"> <i class="fas fa-bars"></i> </div>
						<!-- ================== Responsive Menu ================== -->
						<div class="responsive__menu" :class="{ 'show': isMenuOpen }">
							<div class="responsive__menu-wrapper">
								<div class="responsive__menu_wrap text-start mb-5">
									<div class="logo-wrapper">
										<RouterLink to="/"><h3 style="color: #fff;">AssurZen</h3></RouterLink>
									</div> <i @click="closeMenu" class="fas fa-times close-hide-show"></i> </div>
								<ul class="responsive-sidebar-menu-list">
									<li class="responsive-sidebar-menu-list__item has-dropdown" @click="closeMenu"> 
										<RouterLink to="/">Accueil </RouterLink>
									</li>
									<li class="responsive-sidebar-menu-list__item has-dropdown" > 
										<a href="#about" @click="closeMenu">A propos </a>
									</li>
									<li class="responsive-sidebar-menu-list__item has-dropdown"> 
										<a href="#garantie" @click="closeMenu">Nos Garantie </a>
									</li>
									<li class="responsive-sidebar-menu-list__item has-dropdown"> 
										<a href="#application" @click="closeMenu">Application</a>
									</li>
									                                    <li class="responsive-sidebar-menu-list__item" v-if="!currentUser || !currentUser.id" @click="closeMenu"> 
                                        <RouterLink to="/login"  class="responsive-sidebar-menu-list__link"> Connexion/Inscription</RouterLink> 
                                    </li>
                                    <template v-else>
                                        <li class="responsive-sidebar-menu-list__item" @click="closeMenu"> 
                                            <RouterLink to="/assurance" class="responsive-sidebar-menu-list__link"> Mon espace</RouterLink>
                                        </li>
                                        <li class="responsive-sidebar-menu-list__item"> 
                                            <a @click="LogoutFunction" class="responsive-sidebar-menu-list__link"> Déconnexion</a> 
                                        </li>
                                    </template>
								</ul>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>

	

</template>

<script setup>

	import { RouterLink, useRouter } from 'vue-router';
	import { onMounted, onUnmounted, ref } from 'vue';
	import { isAuthenticated } from '../routes';
	import axiosInstance from '../plugins';


	const currentUser = ref({})
	const router = useRouter()
	const isMenuOpen = ref(false)

	const CurrentUserFunction = async () =>{
		currentUser.value = await isAuthenticated()
	}

	const LogoutFunction = async ()=>{
        const res = await axiosInstance.post('/logout',null,{
            headers:{
                Authorization: `Bearer ${localStorage.getItem("token")}`,
            }
        })
        if (res.status === 200) {
            localStorage.removeItem('token')
            currentUser.value = []
			window.location.href = '/login'
            //router.push('/login')
        }
    }

	function toggleMenu() {
		isMenuOpen.value = !isMenuOpen.value
	}

	function closeMenu() {
		isMenuOpen.value = false
	}


	onMounted(() => {
		const header = document.querySelector('.header__sticky');

		const handleScroll = () => {
			const scrollDown = window.scrollY; // Position actuelle du défilement
			if (scrollDown >= 135) {
			header.classList.add('header__sticky-sticky-menu');
			} else {
			header.classList.remove('header__sticky-sticky-menu');
			}
		};

		// Ajoute l'écouteur d'événement pour le défilement
		window.addEventListener('scroll', handleScroll);

		// Nettoie l'écouteur d'événement lorsque le composant est démonté
		onUnmounted(() => {
			window.removeEventListener('scroll', handleScroll);
		});

		CurrentUserFunction()

	})

</script>

<style scoped>

/* Ajoute des styles si nécessaire */
.header__sticky-sticky-menu {
  position: fixed;
  top: 0;
  width: 100%;
  z-index: 1000;
  background-color: #fff; /* Exemple de style */
  box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
}

@media (max-width: 639px) {
  .btn-mobile-hidden {
    display: none;
  }
}

</style>