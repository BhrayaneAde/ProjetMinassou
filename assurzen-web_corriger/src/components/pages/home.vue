<template>
  
    <!-- Banner Area Start -->
	<div class="banner__one" style="background-image: url(/assets/img/banner/banner-one-bg.png);">
		<div class="container">
			<div class="row align-items-center gy-4 justify-content-center">
				<div class="col-xl-6 col-lg-6">
					<div class="banner__one-content"> <span class="subtitle-one">BIENVENUE SUR ASSURZEN</span>
						<h1>Votre plateforme de déposite pour <span class="highlighted">Assurance</span></h1>
						<p>Enfoncez-vous dans le monde de l'assurance automobile en toute tranquillité avec votre application qui vous permet de planifier le renouvellement de votre assurance.</p>
						<div class="banner__one-content-bottom"> <a href="service.html" class="btn-one">
                                    Télécharger l'application
                                    <i class="fas fa-download"></i>
                                </a>
                                <RouterLink v-if="currentUser && currentUser.id" to="/assurance" class="btn-one ms-2">
                                    Mon espace
                                    <i class="fas fa-arrow-right"></i>
                                </RouterLink>
                            <div class="need-help">
                                <div class="need-help-icon"><i class="flaticon-phone-call"></i></div>
                                <div class="need-help-icon-txt"> <span>Bésoin d'aide?</span> <a href="tel:+2290197265677">+229 019 726 5677</a> </div>
                            </div>
                        </div>
					</div>
				</div>
				<div class="col-xl-6 col-lg-6 col-md-9 text-end">
					<div class="banner__one-image" style="">
						<img src="/assets/img/banner/banner.jpg" style="" alt=""> 
                    </div>
				</div>
			</div>
		</div>
	</div>
	<!-- Banner Area End -->

    <!-- About Area Start -->
	<div class="about__one section-padding" id="about">
		<div class="container">
			<div class="row align-items-center flex-wrap-reverse gy-4">
				<div class="col-xl-6 col-lg-6 col-md-8">
					<div class="about__one-image"> 
                        <div class="images" style="">
                            <img src="/assets/img/about/about-1.jpg" style="" alt="">
                        </div>
                        
						<div class="about__one-image-shape shape-1 animate-zoom-in-out"><img src="/assets/img/shapes/about-shape.png" alt=""></div>
						<div class="about__one-image-shape shape-2 animate-y-axis"><img src="/assets/img/shapes/about-shape-1.png" alt=""></div>
					</div>
				</div>
				<div class="col-xl-6 col-lg-6col-md-9">
					<div class="about__one-content"> <span class="subtitle-one">Pourquoi AssurZen ?</span>
						<h2>Planifier le renouvellement de votre assurance</h2>
						<p class="mb-2">AssurZen est une application web et mobile qui permet à un propriétaire automobile de planifier le renouvellement de son assurance par des déposits en fonction de la date de l'échéance de l'assurance en cours, du mode de déposit (hebdomadaire , quinzaine ou mensuel) et de la durée de l'assurance choisie(Annuelle, Semestrielle, Trimestrielle ou Mensuelle).</p>
						<p class="mb-2">Dans l'optique de parfaire ce projet, nous sommes en partenariat avec CIM SERVICES, une agence de AFG ASSURANCES non Vie qui, une fois au terme des déposits se chargera de la mise en place ou du renouvellement de la dite assurances.</p>
                        <p>AFG ASSURANCES offre une gamme variée de produits de la branche IARDT dont l'assurance automobile, objet de cette application.</p>
                    </div>
				</div>
			</div>
		</div>
	</div>

    <!-- Services Area Start -->
	<div class="services__one" style="padding: 15px 0;" id="garantie">
		<div class="container">
			<div class="services__one-section-title text-center mb-50"> <span class="subtitle-one m-auto">Nos Garanties</span>
				<h2>Elles sont regroupées en deux (2) Packages</h2> 
            </div>

            <div class="package1 mb-3">
                <h5>Premier package</h5>
            </div>

			<div class="service-one__slider-active mb-3 ">
				<swiper :modules="[Autoplay]" :slides-per-view="3" :space-between="50" :loop="true" :autoplay="{ delay: 2500,disableOnInteraction: false}" :breakpoints="{
					0: {
						slidesPerView: 1,
						spaceBetween: 20
					},
					768: {
						slidesPerView: 3,
						spaceBetween: 50
					}
				}" class="swiper-wrapper">
					<swiper-slide class="services__one-service-card swiper-slide" style="background-image: url(assets/img/service/service-1.jpg);">
						<div class="services__one-service-card-icon"> <i class="fas fa-user"></i> </div>
						<h5>Responsabilité Civile</h5>
                     </swiper-slide>
					<swiper-slide class="services__one-service-card swiper-slide" style="background-image: url(assets/img/service/service-2.jpg);">
						<div class="services__one-service-card-icon"> <i class="fas fa-users"></i> </div>
						<h5>Recours Tiers Incendie</h5>
                    </swiper-slide>
					<swiper-slide class="services__one-service-card swiper-slide" style="background-image: url(assets/img/service/service-3.jpg);">
						<div class="services__one-service-card-icon"> <i class="fa-solid fa-shield-halved"></i> </div>
						<h5>Défense et Recours</h5>
                    </swiper-slide>
                    <swiper-slide class="services__one-service-card swiper-slide" style="background-image: url(assets/img/service/service-4.jpg);">
						<div class="services__one-service-card-icon"> <i class="fa-solid fa-car"></i> </div>
						<h5>Protection Chauffeur</h5>
                    </swiper-slide>
                    <swiper-slide class="services__one-service-card swiper-slide" style="background-image: url(assets/img/service/service-3.jpg);">
						<div class="services__one-service-card-icon"> <i class="fa-solid fa-car"></i> </div>
						<h5>CEDEAO</h5>
                    </swiper-slide>
				</swiper>
			</div>

            <div class="package1 mb-3">
                <h5>Deuxième package</h5>
            </div>

            <div class="service-one__slider-active mb-3 ">
				<swiper :modules="[Autoplay]" :slides-per-view="3" :space-between="50" :loop="true" :autoplay="{ delay: 2500,disableOnInteraction: false}" :breakpoints="{
					0: {
						slidesPerView: 1,
						spaceBetween: 20
					},
					768: {
						slidesPerView: 3,
						spaceBetween: 50
					}
				}" class="swiper-wrapper">
					<swiper-slide class="services__one-service-card swiper-slide" style="background-image: url(assets/img/service/service-6.jpg);">
						<div class="services__one-service-card-icon"> <i class="fa-solid fa-triangle-exclamation"></i> </div>
						<h5>Vol et Incendie</h5>
                     </swiper-slide>
					<swiper-slide class="services__one-service-card swiper-slide" style="background-image: url(assets/img/service/service-7.jpg);">
						<div class="services__one-service-card-icon"> <i class="fa-solid fa-car-burst"></i></div>
						<h5>Dommages tout accidents</h5>
                    </swiper-slide>
					<swiper-slide class="services__one-service-card swiper-slide" style="background-image: url(assets/img/service/service-8.jpg);">
						<div class="services__one-service-card-icon"> <i class="fa-solid fa-shield-halved"></i> </div>
						<h5>Bris de glace</h5>
                    </swiper-slide>
                    <swiper-slide class="services__one-service-card swiper-slide" style="background-image: url(assets/img/service/service-9.jpg);">
						<div class="services__one-service-card-icon"> <i class="fa-solid fa-person-falling-burst"></i> </div>
						<h5>Dommages collision</h5>
                    </swiper-slide>
				</swiper>
			</div>

		</div>
	</div>
	<!-- Services Area End -->

	<div class="services__one " style="padding: 35px 0; background-color: #fff;" id="garantie">
		<div class="container">

			<div class="services__one-section-title text-center mb-50"> 
				<span class="subtitle-one m-auto">Nos Avantages</span>
				<h2>AFG ASSURANCES vous offre également des avantages comme :</h2> 
            </div>

			<div class="service-one__slider-active avantage mb-3 ">
				<div class="cards">
					<div class="icon-box bg-primary text-white mx-auto mb-3 rounded-circle d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
						<i class="fas fa-tools"></i>
					</div>
					<h5 class="fw-semibold">Assistance remorquage</h5>
				</div>
				<div class="cards">
					<div class="icon-box bg-primary text-white mx-auto mb-3 rounded-circle d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
						<i class="fas fa-user-check"></i>
					</div>
					<h5 class="fw-semibold">Suivi de la clientèle</h5>
				</div>
				<div class="cards">
					<div class="icon-box bg-primary text-white mx-auto mb-3 rounded-circle d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
						<i class="fas fa-car-crash"></i>
					</div>
					<h5 class="fw-semibold long">Règlement diligent de vos dossiers en cas d'accident</h5>
				</div>
			</div>

		</div>
	</div>

    <!-- Why Choose us Area Start -->
	<div class="why-choose-us__one section-padding" id="application">
		<div class="container">
			<div class="row gy-4 align-items-center">
				<div class="col-xl-6 col-lg-6 col-md-9">
					<div class="why-choose-us__one-content">
						<div class="why-choose-us__one-title"> <span class="subtitle-one">Gesion et suivi du client</span>
							<h2>Gérez vos paiements en toute simplicité</h2>
							<p>Notre application mobile vous permet de gérer vos paiements en toute tranquillité. Connectez-vous en toute sécurité, consultez l'historique de vos paiements et assurez-vous de régler chaque montant à la date convenue. Avec une interface intuitive et fluide, rester à jour avec vos finances n'a jamais été aussi simple !</p>
						</div>
						<a href="#" class="btn-one">Télécharger l'application
                                <i class="fas fa-download"></i>
						</a> </div>
				</div>
				<div class="col-xl-5 offset-xl-1 col-lg-5 offset-lg-1 col-md-10">
					<div class="why-choose-us__one-image text-end">
						<div class="why-choose-us__one-image-shape"> 
							<img class="shape shape-1 animate-x-axis" src="/assets/img/why/why-shape-1-1.jpg" alt="">
						</div> 
						<div class="images" style="">
							<img src="/assets/img/why/why-1-1.jpg" alt="" style=""> 
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- Why choose us Area End -->

    <!-- Testimonial, FAQ & Counter Up Start -->
	<div class="testimonial-faq-counter__wrapper pt-100 pb-100">
		<div class="container">
			<div class="row gy-4 justify-content-center">
				<!-- <div class="col-xl-6 col-lg-6 col-md-10">
					<div class="testimonial__one">
						<div class="swiper testimonial__one-slider-active">
							<div class="swiper-wrapper">
								<div class="testimonial__one-single-slider swiper-slide">
									<div class="slider-quote"> <i class="fas fa-quote-left"></i> </div>
									<div class="testimonial__one-single-slider-user">
										<div class="testimonial__one-single-slider-user-name">
											<h4>Michael Ramirez</h4> <span>CEO Founder</span> </div>
										<div class="testimonial__one-single-slider-user-rating"> <i class="fas fa-star"></i> <i class="fas fa-star"></i> <i class="fas fa-star"></i> <i class="fas fa-star"></i> <i class="fas fa-star not-rated"></i> </div>
									</div>
									<p>Working with Cosion was transformative. Their tailored strategies and expert insights drove exceptional growth, significantly improving our efficiency and market position.</p>
								</div>
							</div>
						</div>
					</div>
				</div> -->
				<div class="col-xl-9 col-lg-9 col-md-11">
					<!-- FAQ Area Start -->
					<div class="faq__one">
						<div class="faq__one-content mb-40"> <span class="subtitle-one">Étapes à Suivre</span>
							<h2>Comment créer votre compte ?</h2> </div>
							<div class="faq-collapse">
								<div class="faq-collapse-item">
									<div class="faq-collapse-item-card" :class="{ active: activeIndex === 0 }">
										<div class="faq-collapse-item-card-header" @click="toggle(0)">
											<h6>1. Remplir le formulaire</h6>
											<i :class="activeIndex === 0 ? 'fas fa-minus-circle' : 'fas fa-plus-circle'"></i>
										</div>
										<div class="faq-collapse-item-card-header-content"
											:class="{ active: activeIndex === 0, 'display-none': activeIndex !== 0 }">
											<p>
												Indiquez vos informations personnelles comme le nom, prénoms, numéro de téléphone,NPI (Numéro Personnelle d'Identification) et créez un mot de passe, etc.
											</p>
										</div>
									</div>
								</div>

								<div class="faq-collapse-item">
									<div class="faq-collapse-item-card" :class="{ active: activeIndex === 1 }">
										<div class="faq-collapse-item-card-header" @click="toggle(1)">
											<h6>2. Enregistrement sécurisé</h6>
											<i :class="activeIndex === 1 ? 'fas fa-minus-circle' : 'fas fa-plus-circle'"></i>
										</div>
										<div class="faq-collapse-item-card-header-content"
											:class="{ active: activeIndex === 1, 'display-none': activeIndex !== 1 }">
											<p>
												Vos informations sont enregistrées de manière sécurisée pour vous permettre d'accéder à votre espace personnel.
											</p>
										</div>
									</div>
								</div>

								<div class="faq-collapse-item">
									<div class="faq-collapse-item-card" :class="{ active: activeIndex === 2 }">
										<div class="faq-collapse-item-card-header" @click="toggle(2)">
											<h6>3. Compte créé</h6>
											<i :class="activeIndex === 2 ? 'fas fa-minus-circle' : 'fas fa-plus-circle'"></i>
										</div>
										<div class="faq-collapse-item-card-header-content"
											:class="{ active: activeIndex === 2, 'display-none': activeIndex !== 2 }">
											<p>
												Votre compte est prêt ! Connectez-vous et commencez à gérer vos services en toute simplicité.
											</p>
										</div>
									</div>
								</div>
							</div>
					</div>
					<!-- FAQ Area End -->
				</div>
				<!-- <div class="col-xl-12">
					
					<div class="counter-up__one">
						<div class="counter-single">
							<div class="icon"> <i class="flaticon-good-feedback"></i> </div>
							<div class="counter-single-content">
								<div class="top">
									<h2 class="counter">65</h2>
									<h2>k</h2> </div> <span>Client Review</span> </div>
						</div>
						<div class="counter-single">
							<div class="icon"> <i class="flaticon-creativity"></i> </div>
							<div class="counter-single-content">
								<div class="top">
									<h2 class="counter">70</h2>
									<h2>+</h2> </div> <span>Wining Award</span> </div>
						</div>
					</div>
					
				</div> -->
			</div>
		</div>
	</div>
	<!-- Testimonial, FAQ & Counter Up End -->

</template>

<script  setup>

import { Swiper, SwiperSlide } from 'swiper/vue';
import { Autoplay } from 'swiper/modules';
import 'swiper/css';
import 'swiper/css/autoplay';

import { ref, onMounted } from 'vue'
import { RouterLink } from 'vue-router'
import { isAuthenticated } from '../routes'

// L'index actif (le premier est ouvert par défaut)
const activeIndex = ref(0)

// Fonction pour changer la section ouverte
const toggle = (index) => {
  activeIndex.value = activeIndex.value === index ? null : index
}

// Auth state for showing "Mon espace"
const currentUser = ref(null)
onMounted(async () => {
  currentUser.value = await isAuthenticated()
})


</script>

<style scoped>
.faq-collapse-item-card-header {
  cursor: pointer;
  display: flex;
  justify-content: space-between;
  align-items: center;
}

/* Style par défaut de la réponse masquée */
.faq-collapse-item-card-header-content {
  max-height: 0;
  overflow: hidden;
  opacity: 0;
  transition: max-height 0.4s ease, opacity 0.4s ease;
}

/* Quand la réponse est active (visible) */
.faq-collapse-item-card-header-content.active {
  max-height: 500px; /* valeur suffisamment grande pour contenir le contenu */
  opacity: 1;
}

.banner__one-image{
	width: 546px; 
	height: 552px; 
	display: flex;
	align-items: center; 
	justify-content: center; 
	overflow: hidden;
}
.banner__one-image img{
	max-width: 100%; 
	max-height: 100%; 
	width: 100%; 
	height: 100%; 
	object-fit: cover;
}

.about__one-image .images{
	display: flex; 
	align-items: center; 
	justify-content: center; 
	overflow: hidden; 
	width: 440px; 
	height: 551px;
}

.about__one-image .images img{
	max-width: 100%; 
	max-height: 100%; 
	width: 100%; 
	height: 100%; 
	object-fit: cover;
}

.why-choose-us__one-image .images{
	width: 451px; 
	height: 519px; 
	display: flex;
	align-items: center; 
	justify-content: center; 
	overflow: hidden; 
	border-radius: 30px;
}

.why-choose-us__one-image .images img{
	max-width: 100%; 
	max-height: 100%; 
	width: 100%; 
	height: 100%; 
	object-fit: cover;
}


@media (max-width: 639px) {
	.banner__one-image{
		width: 100%; 
		height: 352px; 
		display: flex;
		align-items: center; 
		justify-content: center; 
		overflow: hidden;
	}
	.about__one-image .images{
		width: 100%; 
		height: 352px; 
		display: flex;
		align-items: center; 
		justify-content: center; 
		overflow: hidden;
	}

	.why-choose-us__one-image .images{
		width: 100%; 
		height: 452px; 
		display: flex;
		align-items: center; 
		justify-content: center; 
		overflow: hidden; 
		border-radius: 30px;
	}
}

.bg-primary{
	background-color: #00C486 !important;
}

.avantage{
	display: flex;
	align-items: center;
	justify-content: space-between;
}

.avantage .cards{
	width: 30%;
	height: 200px;
	display: flex;
	align-items: center;
	justify-content: center;
	flex-direction: column;
	background: #fff;
	padding: 20px;
	border-radius: 10px;
	box-shadow: 0px 0px 20px rgba(0, 0, 0, 0.1);
}
.avantage .cards .icon-box{
	width: 100%;
	height: 60%;
	display: flex;
	align-items: center;
	justify-content: center;
}
.avantage .cards .long{
	text-align: center;
	font-size: 16px;
	font-weight: 600;
	color: #000;
	width: 100%;
	height: 40%;
	display: flex;
	align-items: center;
	justify-content: center;
}

</style>