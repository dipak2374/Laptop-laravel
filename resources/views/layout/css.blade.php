<style>
    :root {
        --primary-green: #12c766;
        --primary-green-dark: #0ea85a;
        --primary-green-light: #e9f9f1;
        --accent-yellow: #fff400;
        --text-dark: #333;
        --text-black: #000;
        --text-gray: #666;
        --text-light-gray: #777;
        --text-white: #ffffff;
        --bg-white: #ffffff;
        --bg-light: #f3fdfa;
        --bg-black: #000000;
        --border-light: #e5e5e5;
        --text-white-dark: #555555;
        --border-dashed: rgba(0, 0, 0, 0.15);
        --shadow-light: 0 4px 8px rgba(0, 0, 0, 0.2);
        --icon-green: #12c722;
    }

    body {
        margin: 0;
        font-family: Arial, sans-serif;
    }

    .dropdown {
        position: relative;
        display: inline-block;
    }   

    .dropdown-toggle {
        cursor: pointer;
    }

    .dropdown-menu {
        display: none;
        position: absolute;
        background-color: var(--bg-white);
        min-width: 160px;
        /* box-shadow: 0px 8px 16px 0px rgba(255, 255, 255, 0.2); */
        padding: 12px 16px;
        z-index: 1;
        list-style: none;
        margin: 0;
        top: 100%;
        left: 0;
    }

    .dropdown-menu li {
        padding: 8px 0;
    }

    .dropdown-menu a {
        color: var(--text-dark);
        text-decoration: none;
        display: block;
    }

    .dropdown-menu a:hover {
        color: var(--primary-green);
    }

    .dropdown:hover .dropdown-menu {
        display: block;
    }

    .dropdown-toggle i {
        margin-left: 5px;
        font-size: 0.8em;
    }

    .main-header {
        width: 100%;
    }

    .header-top {
        background: var(--primary-green);
        padding: 6px;
    }

    .header-top .container {
        max-width: 1350px;
        margin: auto;
        display: flex;
        align-items: center;
        gap: 55px;
    }

    .logo img {
        height: 54px;
    }

    .location {
        background: var(--bg-white);
        padding: 11px 12px;
        border-radius: 5px;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .location select {
        border: none;
        outline: none;
    }

    .search-container {
        flex: 1;
    }

    .search-container input {
        width: 55%;
        padding: 14px 15px;
        border-radius: 5px;
        border: none;
        outline: none;
    }

    .search-container .search-icon {
        position: relative;
        right: 40px;
        /* top: 50%; */
        transform: translateY(-0%);
        color: black;
        cursor: pointer;
    }

    .kia{
        color: var(--text-white);
    }

    /* .login button {
        background: #0ea85a;
        color: #fff;
        border: 1px solid #fff;
        padding: 5px;
        width: 150px;
        border-radius: 5px;
        text-decoration: none;
        display: flex;
        justify-content: space-evenly;
        align-items: center;
        font-size: 20px;
        cursor: pointer;
    }

    .login img{
        width: 30px;
    }

    .login button:hover{
        background: #fff400; 
        color: black;
    } */

    .header-bottom {
        background: var(--bg-white);
        border-top: 1px solid var(--border-light);
        box-shadow: var(--shadow-light);
        position: relative; 
        z-index: 1;
    }

    .header-bottom .nav-container {
        max-width: 1350px;
        margin: auto;
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px 0;
        position: relative;
    }

    .mobile-menu-toggle {
        display: none;
        background: none;
        border: none;
        font-size: 24px;
        cursor: pointer;
        color: var(--text-dark);
    }

    .nav-menu {
        list-style: none;
        display: flex;
        gap: 25px;
        padding: 0;
        margin: 0;
    }

    .nav-menu a {
        text-decoration: none;
        color: var(--text-dark);
        font-weight: 500;
    }

    .nav-menu a:hover{
        color: var(--text-black);
       font-weight: 700;
    }

    .profile a{
        color: var(--text-white);
    }

    .talk-btn {
        position: absolute;
        right: 0%;
        padding: 7px 20px;
        border-radius: 30px;
        background: var(--primary-green);
        font-size: 15px;
        display: flex;
        bottom: 5px;
        align-items: center;
        gap: 8px
        /* color: #fff;
        text-decoration: none; */
        /* font-weight: 600; */
        /* box-shadow: 0 8px 20px rgba(0, 0, 0, 0.35); */
        /* transition: 0.3s; */
    }

    .talk-btn:hover {
        color: var(--text-black);
        background: var(--accent-yellow);
        /* transform: translateY(-2px); */
        /* box-shadow: 0 12px 25px rgba(0, 0, 0, 0.418); */
    }

    .footer {
        background: var(--bg-light);
        padding: 40px 20px ;
        color: var(--text-white-dark);
        border-top: 1px solid var(--border-light);
    }

    .footer-container {
        max-width: 1350px;
        margin: auto;
        text-align: left;
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 60px;
    }

    .footer-box h3 {
        font-size: 22px;
        margin-bottom: 10px;
        color: var(--text-dark);
    }

    .footer-box h4 {
        font-size: 16px;
        margin-bottom: 10px;
        color: var(--text-dark);
    }

    .footer-box p {
        font-size: 14px;
        color: var(--text-gray);
        /* line-height: 1.6; */
    }

    .footer-box ul {
        list-style: none;
        padding-inline-start: 0px;
    }

    .footer-box ul li {
        margin-bottom: 8px;
        border: 1px solid var(--border-light);
        border-right: 0;
        border-left: 0;
        border-top: 0;
        border-style: dashed;
        padding: 5px;
    }

    .footer-box ul li a {
        text-decoration: none;
        color: var(--text-black);
        font-size: 16px;
        padding: 15px;
        transition: 0.3s;
    }

    .footer-box ul li a:hover {
        color: var(--primary-green);
    }

    .footers-box h3{
        text-align: center;
    }

    .apps-url {
        display: grid;
        grid-template-columns: 1fr 1fr;
        /* text-align: center; */
    }

    .app a {
        color: var(--text-white);
        text-decoration: none;
    }

    .app img{
        width: 140px;
    }

    .play a {
        color: var(--text-white);
        text-decoration: none;
    }

    .play img{
        width: 140px;
    }

    .footer-text{
        background: var(--bg-light-green);
        border-top: 1px solid var(--border-light);
        margin-top: 30px;
        padding: 15px 0;
    }

    .footer-mideal{
        max-width: 1350px;
        margin: auto;
    }

    /* .text p{
        padding: 12px;
        font-size: 13px;
    } */

    /* Bottom */
    .footer-bottom {
        display: grid;
        grid-template-columns: 1fr 8fr 1fr 1fr;
    }

    .demo{
        width:500px;
    }

    .deal{
        /* text-align: right; */
        width: 300px;
    }

    .terms{
        /* text-align: right; */
        width: 270px;
    }

    .terms a{
        color: var(--text-black);
        font-weight: 400;
        text-decoration: none;
    }

    .terms a:hover{
        color: var(--primary-green);
    }

    .social{
        width: fit-content;
        /* padding-left: 30%; */
    }

    .footer-bottom p {
        font-size: 13px;
        color: var(--text-gray);
    }


    .info-box {
        display: flex;
        align-items: center;
        margin-bottom: 15px;
        color: var(--text-dark);
    }

    .info-box i {
        font-size: 18px;
        color: var(--primary-green);
        margin-right: 12px;
    }

    @media (max-width: 1024px) {
        .header-top .container {
            gap: 30px;
        }

        .search-container input {
            width: 100%;
        }

        .talk-btn {
            right: 20px;
        }

        .footer-container {
            gap: 40px;
        }

        .footer-bottom {
            grid-template-columns: 1fr 1fr;
        }

        .demo {
            width: 100%;
            display: none;
        }

        .deal {
            width: 100%;
        }

        .terms {
            width: 100%;
        }

        .social {
            width: 100%;
            text-align: right;
        }
    }

    @media (max-width: 768px) {
        .header-top .container {
            flex-wrap: wrap;
            gap: 15px;
            padding: 10px;
        }

        .logo img {
            height: 44px;
        }

        .search-container {
            flex: 1;
            min-width: 200px;
            order: 3;
            width: 100%;
        }

        .search-container input {
            width: 100%;
            padding: 10px 12px;
            font-size: 14px;
        }

        .kia {
            order: 2;
            font-size: 14px;
            margin-left: auto;
        }

        .mobile-menu-toggle {
            display: block;
        }

        .nav-menu {
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            display: none;
            flex-direction: column;
            gap: 0;
            background: var(--bg-white);
            padding: 15px;
            border-top: 1px solid var(--border-light);
            box-shadow: var(--shadow-light);
            margin-top: -10px;
        }

        .nav-menu.active {
            display: flex;
        }

        .nav-menu a {
            padding: 12px 0;
            border-bottom: 1px solid var(--border-light);
            display: block;
        }

        .nav-menu .dropdown {
            display: block;
            width: 100%;
        }

        .nav-menu .dropdown-menu {
            position: static;
            display: none;
            background: var(--bg-light);
            box-shadow: none;
            padding: 10px 15px;
            margin: 10px 0 0 0;
        }

        .nav-menu .dropdown.active .dropdown-menu {
            display: block;
        }

        .dropdown-toggle {
            display: flex;
            justify-content: space-between;
            align-items: center;
            width: 100%;
        }

        .profile {
            position: static;
        }

        .talk-btn {
            position: static;
            width: 100%;
            justify-content: center;
            margin-top: 10px;
            padding: 10px 20px;
        }

        .footer-container {
            grid-template-columns: 1fr;
            gap: 30px;
        }

        .footer-box,
        .footers-box {
            /* text-align: center; */
        }

        .footer-box h3,
        .footer-box h4,
        .footers-box h3 {
            margin-bottom: 15px;
        }

        .apps-url {
            justify-content: center;
            gap: 15px;
        }

        .footer-bottom {
            grid-template-columns: 1fr;
            gap: 15px;
        }

        .deal,
        .terms,
        .social {
            width: 100%;
        }

        .terms {
            text-align: center;
        }

        .terms h4 {
            margin: 0;
        }

        .social {
            display: flex;
            justify-content: center;
            gap: 20px;
            text-align: center;
        }

        .social a {
            display: inline-block;
        }

        .footer-bottom p {
            text-align: center;
        }

        .footer-text p {
            text-align: center;
            padding: 0 10px;
        }
    }

    @media (max-width: 576px) {
        .header-top .container {
            flex-direction: column;
            gap: 12px;
            padding: 8px;
        }

        .logo img {
            height: 40px;
        }

        .search-container input {
            padding: 8px 10px;
            font-size: 12px;
        }

        .search-container .search-icon {
            right: 30px;
        }

        .kia {
            font-size: 12px;
            order: unset;
            margin-left: 0;
        }

        .nav-menu {
            padding: 10px;
        }

        .nav-menu a {
            font-size: 14px;
            padding: 10px 0;
        }

        .talk-btn {
            font-size: 13px;
            padding: 8px 15px;
        }

        .header-bottom {
            padding: 5px 0;
        }

        .dropdown-menu li {
            padding: 6px 0;
        }

        .dropdown-menu a {
            font-size: 13px;
        }

        .footer {
            padding: 30px 15px 0;
        }

        .footer-box h3,
        .footer-box h4,
        .footers-box h3 {
            font-size: 18px;
        }

        .footer-box p {
            font-size: 12px;
        }

        .apps-url {
            grid-template-columns: 1fr;
            gap: 10px;
        }

        .app,
        .play {
            width: 100%;
        }

        .app button,
        .play button {
            width: 100%;
        }

        .app button a,
        .play button a {
            display: block;
        }

        .info-box {
            margin-bottom: 10px;
        }

        .info-box i {
            font-size: 16px;
            margin-right: 8px;
        }

        .info-box span {
            font-size: 13px;
        }

        .footer-bottom p {
            font-size: 11px;
        }

        .social a img {
            height: 30px;
            width: 30px;
        }

        .footer-text p {
            font-size: 11px;
        }
    }

    @media (max-width: 400px) {
        .header-top {
            padding: 4px;
        }

        .header-top .container {
            gap: 8px;
            padding: 6px;
        }

        .logo img {
            height: 35px;
        }

        .search-container input {
            padding: 6px 8px;
            font-size: 11px;
        }

        .search-container .search-icon {
            right: 25px;
            font-size: 14px;
        }

        .kia {
            font-size: 11px;
        }

        .nav-menu a {
            font-size: 13px;
            padding: 8px 0;
        }

        .talk-btn {
            font-size: 12px;
            padding: 6px 12px;
            text-align: center;
        }

        .footer {
            padding: 20px 10px 0;
        }

        .footer-container {
            gap: 20px;
        }

        .footer-box h3,
        .footer-box h4,
        .footers-box h3 {
            font-size: 16px;
            margin-bottom: 10px;
        }

        .footer-box p {
            font-size: 11px;
        }

        .apps-url {
            gap: 8px;
        }

        .app button,
        .play button {
            padding: 4px 8px;
            font-size: 12px;
        }

        .app i,
        .play i {
            font-size: 16px;
        }

        .info-box {
            margin-bottom: 8px;
        }

        .info-box i {
            font-size: 14px;
            margin-right: 6px;
        }

        .info-box span {
            font-size: 11px;
        }

        .footer-bottom p {
            font-size: 10px;
        }

        .social {
            gap: 15px;
        }

        .social a img {
            height: 25px;
            width: 25px;
        }

        .footer-text {
            margin-top: 20px;
            padding: 10px 0;
        }

        .footer-text p {
            font-size: 10px;
            padding: 0 5px;
        }

        .footer-mideal {
            padding: 0 5px;
        }
    }
</style>