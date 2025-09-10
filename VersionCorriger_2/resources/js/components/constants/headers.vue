<template>
    <!-- Header -->
    <div class="header header-one">
        <RouterLink to="/"  class="d-inline-flex d-sm-inline-flex align-items-center d-md-inline-flex d-lg-none align-items-center device-logo">
                <!-- <img src="/assets/img/logo.png" class="img-fluid logo2" alt="Logo" style="height:40px; width:120px;"> -->
                <h3>AssurZen</h3>
        </RouterLink>
        <div class="main-logo d-inline float-start d-lg-flex align-items-center d-none d-sm-none d-md-none">
            <div class="logo-white">
                <a href="index.html">
                    <!-- <img src="/assets/img/logo-full-white.png" class="img-fluid logo-blue" alt="Logo"> -->
                    <h3 style="color: white;">AssurZen</h3>
                </a>
                <a href="index.html">
                    <!-- <img src="/assets/img/logo-small-white.png" class="img-fluid logo-small" alt="Logo"> -->
                </a>
            </div>
            <div class="logo-color">
                <RouterLink to="/">
                    <!-- <img src="/assets/img/logo.png" class="img-fluid logo-blue" alt="Logo" style="height:40px; width:120px;"> -->
                    <h3>AssurZen</h3>
                </RouterLink>
                <RouterLink to="/">
                    <!-- <img src="/assets/img/logo-small.png" class="img-fluid logo-small" alt="Logo" style="height:32px; width:32px;"> -->
                </RouterLink>
            </div>
        </div>
        <!-- Sidebar Toggle -->
        <a href="javascript:void(0);" id="toggle_btn">
            <span class="toggle-bars">
                <span class="bar-icons"></span>
                <span class="bar-icons"></span>
                <span class="bar-icons"></span>
                <span class="bar-icons"></span>
            </span>
        </a>
        <!-- /Sidebar Toggle -->

        <!-- Search -->
        <div class="top-nav-search">
            <form>
                <input type="text" class="form-control" placeholder="Search here">
                <button class="btn" type="submit"><i class="fas fa-search"></i></button>
            </form>
        </div>
        <!-- /Search -->

        <!-- Mobile Menu Toggle -->
        <a class="mobile_btn" @click="showCanvas">
            <i class="fas fa-bars"></i>
        </a>
        <!-- /Mobile Menu Toggle -->

        <!-- Header Menu -->
        <ul class="nav nav-tabs user-menu">
            <!-- Flag -->
            <!-- <li class="nav-item dropdown has-arrow flag-nav">
                <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown" href="#" role="button">
                    <img src="/assets/img/flags/us1.png" alt="flag" ><span>English</span>
                </a>
                <div class="dropdown-menu dropdown-menu-end">
                    <a href="javascript:void(0);" class="dropdown-item">
                        <img src="/assets/img/flags/us.png" alt="flag" ><span>English</span>
                    </a>
                    <a href="javascript:void(0);" class="dropdown-item">
                        <img src="/assets/img/flags/fr.png" alt="flag" ><span>French</span>
                    </a>
                    <a href="javascript:void(0);" class="dropdown-item">
                        <img src="/assets/img/flags/es.png" alt="flag" ><span>Spanish</span>
                    </a>
                    <a href="javascript:void(0);" class="dropdown-item">
                        <img src="/assets/img/flags/de.png" alt="flag" ><span>German</span>
                    </a>
                </div>
            </li> -->
            <!-- /Flag -->
            <!-- <li class="nav-item dropdown  flag-nav dropdown-heads">
                <a class="nav-link" data-bs-toggle="dropdown" href="#" role="button">
                    <i class="fe fe-bell"></i> <span class="badge rounded-pill"></span>
                </a>
                <div class="dropdown-menu notifications">
                    <div class="topnav-dropdown-header">
                        <div class="notification-title">Notifications <a href="notifications.html">View all</a></div>
                        <a href="javascript:void(0)" class="clear-noti d-flex align-items-center">Mark all as read <i class="fe fe-check-circle"></i></a>
                    </div>
                    <div class="noti-content">
                        <ul class="notification-list">
                            <li class="notification-message">
                                <a href="profile.html">
                                    <div class="d-flex">
                                        <span class="avatar avatar-md active">
                                            <img class="avatar-img rounded-circle" alt="avatar-img" src="/assets/img/profiles/avatar-02.jpg">
                                        </span>
                                        <div class="media-body">
                                            <p class="noti-details"><span class="noti-title">Lex Murphy</span> requested access to <span class="noti-title">UNIX directory tree hierarchy</span></p>
                                            <div class="notification-btn">
                                                <span class="btn btn-primary">Accept</span>
                                                <span class="btn btn-outline-primary">Reject</span>
                                            </div>
                                            <p class="noti-time"><span class="notification-time">Today at 9:42 AM</span></p>
                                        </div>
                                    </div>
                                </a>
                            </li>
                            <li class="notification-message">
                                <a href="profile.html">
                                    <div class="d-flex">
                                        <span class="avatar avatar-md active">
                                            <img class="avatar-img rounded-circle" alt="avatar-img" src="/assets/img/profiles/avatar-10.jpg">
                                        </span>
                                        <div class="media-body">
                                            <p class="noti-details"><span class="noti-title">Ray Arnold</span> left 6 comments <span class="noti-title">on Isla Nublar SOC2 compliance report</span></p>
                                            <p class="noti-time"><span class="notification-time">Yesterday at 11:42 PM</span></p>
                                        </div>
                                    </div>
                                </a>
                            </li>
                            <li class="notification-message">
                                <a href="profile.html">
                                    <div class="d-flex">
                                        <span class="avatar avatar-md">
                                            <img class="avatar-img rounded-circle" alt="avatar-img" src="/assets/img/profiles/avatar-13.jpg">
                                        </span>
                                        <div class="media-body">
                                            <p class="noti-details"><span class="noti-title">Dennis Nedry</span> commented on <span class="noti-title"> Isla Nublar SOC2 compliance report</span></p>
                                            <blockquote>
                                                “Oh, I finished de-bugging the phones, but the system's compiling for eighteen minutes, or twenty.  So, some minor systems may go on and off for a while.”
                                            </blockquote>
                                            <p class="noti-time"><span class="notification-time">Yesterday at 5:42 PM</span></p>
                                        </div>
                                    </div>
                                </a>
                            </li>
                            <li class="notification-message">
                                <a href="profile.html">
                                    <div class="d-flex">
                                        <span class="avatar avatar-md">
                                            <img class="avatar-img rounded-circle" alt="avatar-img" src="/assets/img/profiles/avatar-05.jpg">
                                        </span>
                                        <div class="media-body">
                                            <p class="noti-details"><span class="noti-title">John Hammond</span> created <span class="noti-title">Isla Nublar SOC2 compliance report</span></p>
                                            <p class="noti-time"><span class="notification-time">Last Wednesday at 11:15 AM</span></p>
                                        </div>
                                    </div>
                                </a>
                            </li>
                        </ul>
                    </div>
                    <div class="topnav-dropdown-footer">
                        <a href="#">Clear All</a>
                    </div>
                </div>
            </li> -->
            <!-- User Menu -->
            <li class="nav-item dropdown">
                <a href="javascript:void(0)" class="user-link  nav-link" data-bs-toggle="dropdown">
                    <span class="user-img" v-if="currentUser.photo">
                        <img :src="currentUser.photo" alt="img" class="profilesidebar">
                        <span class="animate-circle"></span>
                    </span>
                    <span class="user-img" v-else>
                        <div class="profilesidebar avatars" :style="{backgroundColor: currentUser.bgcolor}">{{ userInitials }}</div>
                        <span class="animate-circle"></span>
                    </span>
                    <span class="user-content">
                        <span class="user-name">{{ currentUser.nom }} {{ currentUser.prenom }}</span>
                        <span class="user-details">{{ currentUser.role }}</span>
                    </span>
                </a>
                <div class="dropdown-menu menu-drop-user">
                    <div class="profilemenu">
                        <div class="subscription-menu">
                            <ul>
                                <li>
                                    <RouterLink class="dropdown-item" to="/compte">Mon Compte</RouterLink>
                                </li>
                                <li>
                                    <RouterLink class="dropdown-item" to="/password">Mot de passe</RouterLink>
                                </li>
                            </ul>
                        </div>
                        <div class="subscription-logout">
                            <ul>
                                <li class="pb-0">
                                    <a class="dropdown-item" @click="LogoutFunction">Déconnexion</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </li>
            <!-- /User Menu -->

        </ul>

        <!-- /Header Menu -->

    </div>
    <!-- /Header -->

    <div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasRightSide" aria-labelledby="offcanvasRightLabel" style="width: 250px !important;">
        <div class="offcanvas-header">
            <h5 id="offcanvasRightLabel"><span class="me-2"><i class="fas fa-bars"></i></span>Menu</h5>
            <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div> <!-- end offcanvas-header-->

        <div class="offcanvas-body">

            <div>
                <div class="sidebar-inner">
                    <div id="sidebar-menu" class="sidebar-menu">
                        <ul class="sidebar-vertical" style="display: flex; flex-direction: column; gap: 10px;">

                            <li class="submenu mb-1" data-bs-dismiss="offcanvas">
                                <router-link to="/"  class=""><i class="fe fe-home"></i> <span> Tableau de bord</span> </router-link>
                            </li>

                            <li class="submenu mb-1" data-bs-dismiss="offcanvas">
                                <router-link to="/client" ><i class="fe fe-users"></i> <span> Liste des clients</span> </router-link>
                            </li>

                            <li class="submenu mb-1" data-bs-dismiss="offcanvas">
                                <router-link to="/categorie" ><i class="fe fe-layers"></i> <span> Catégorie</span> </router-link>
                            </li>

                            <li class="submenu mb-1" data-bs-dismiss="offcanvas">
                                <router-link to="/tarifs"><i class="fe fe-grid"></i> <span> Grille des tarifs</span> </router-link>
                            </li>

                            <li class="submenu mb-1" data-bs-dismiss="offcanvas">
                                <router-link to="/assurance" ><i class="fe fe-shield"></i> <span> Assurance</span> </router-link>
                            </li>

                            <li class="submenu mb-1" data-bs-dismiss="offcanvas">
                                <router-link to="/paiement" ><i class="fe fe-credit-card"></i> <span> Paiement</span> </router-link>
                            </li>

                            <li class="submenu mb-1" data-bs-dismiss="offcanvas">
                                <router-link to="/user" ><i class="fe fe-user"></i> <span> Utilisateur</span> </router-link>
                            </li>

                            <!-- Extras -->
                        </ul>
                    </div>
                </div>
            </div>

        </div> <!-- end offcanvas-body-->
    </div> <!-- end offcanvas-->

</template>

<script setup>
    import { computed, onMounted, ref } from 'vue';
    import { isAuthenticated } from '../../router';
    import { RouterLink, useRouter } from 'vue-router';
    import axiosInstance from '../../plugin';

    let filtercanvas

    const currentUser = ref([])

    const router = useRouter()

    const CurrentUserFunction = async ()=>{
        currentUser.value = await isAuthenticated()
    }

    const userInitials = computed(()=>{
        const nom = currentUser.value.nom || '';
        const prenom = currentUser.value.prenom || ''

        return `${nom.charAt(0)}${prenom.charAt(0)}`.toUpperCase()
    })

    const LogoutFunction = async ()=>{
        const res = await axiosInstance.post('/logout',null,{
            headers:{
                Authorization: `Bearer ${localStorage.getItem("token")}`,
            }
        })
        if (res.status === 200) {
            localStorage.removeItem('token')
            currentUser.value = []
            router.push('/login')
        }
    }

    const showCanvas = ()=>{
        filtercanvas.show()
    }

    onMounted(()=>{

        filtercanvas = new bootstrap.Offcanvas(document.getElementById('offcanvasRightSide'))
        CurrentUserFunction()
    })

</script>

<style scoped>

.avatars{
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-weight: bold;
    font-size: 18px;
    border-radius: 50%;
}

.submenu a{
    text-decoration: none;
    font-size: 18px;
    color: #3F4254;
}

.router-link-exact-active{
    color: #7539FF !important;
    border-radius: 0px;
    font-weight: 600;
}

</style>
