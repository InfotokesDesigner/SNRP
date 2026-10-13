<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="description" content="SNRP - Sistema Nacional de Registo Patrimonial. Consulte e acompanhe informações patrimoniais numa plataforma digital.">

    <title>SNRP | Sistema Nacional de Registo Patrimonial</title>

    <style>
        :root {
            --azul: #063b73;
            --azul-escuro: #04294f;
            --azul-medio: #0b63b6;
            --azul-claro: #72c3ff;
            --fundo: #f4f7fb;
            --texto: #1f2937;
            --texto-suave: #64748b;
            --branco: #ffffff;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: var(--fundo);
            color: var(--texto);
            line-height: 1.6;
        }

        a {
            text-decoration: none;
        }

        .container {
            width: min(1120px, 90%);
            margin: 0 auto;
        }

        /* CABEÇALHO */

        .navbar {
            background: var(--azul);
            color: var(--branco);
            padding: 16px 0;
            position: relative;
            z-index: 10;
        }

        .nav-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 24px;
        }

        .logo {
            color: var(--branco);
            font-size: 28px;
            font-weight: 800;
            letter-spacing: 1px;
        }

        .logo span {
            color: var(--azul-claro);
        }

        .logo small {
            display: block;
            font-size: 10px;
            letter-spacing: 1.5px;
            font-weight: normal;
            line-height: 1.3;
        }

        .nav-links {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 10px;
            flex-wrap: wrap;
        }

        .nav-link {
            display: inline-block;
            color: var(--branco);
            padding: 10px 14px;
            border-radius: 6px;
            transition: 0.25s;
        }

        .nav-link:hover {
            background: rgba(255, 255, 255, 0.12);
        }

        .nav-login {
            border: 1px solid rgba(255, 255, 255, 0.8);
        }

        .nav-register {
            background: var(--branco);
            color: var(--azul);
            font-weight: bold;
        }

        .nav-register:hover {
            background: #e7f2ff;
        }

        /* BANNER PRINCIPAL */

        .hero {
            position: relative;
            min-height: 510px;
            display: flex;
            align-items: center;
            overflow: hidden;
            color: var(--branco);
            background: var(--azul);
        }

        .hero-image {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
            z-index: 0;
        }

        .hero-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(
                90deg,
                rgba(4, 41, 79, 0.96) 0%,
                rgba(6, 59, 115, 0.85) 55%,
                rgba(6, 59, 115, 0.35) 100%
            );
            z-index: 1;
        }

        .hero-content {
            position: relative;
            z-index: 2;
            width: min(760px, 90%);
            padding: 75px 0;
            margin-left: max(5%, calc((100% - 1120px) / 2));
        }

        .hero-label {
            display: inline-block;
            padding: 7px 13px;
            margin-bottom: 20px;
            border: 1px solid rgba(255, 255, 255, 0.35);
            border-radius: 30px;
            background: rgba(255, 255, 255, 0.10);
            font-size: 12px;
            font-weight: bold;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .hero h1 {
            max-width: 760px;
            font-size: clamp(34px, 5vw, 52px);
            line-height: 1.15;
            margin-bottom: 22px;
        }

        .hero h1 span {
            color: var(--azul-claro);
        }

        .hero p {
            max-width: 660px;
            margin-bottom: 30px;
            color: #edf5ff;
            font-size: 18px;
            line-height: 1.8;
        }

        .buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 13px;
        }

        .btn {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            min-height: 47px;
            padding: 12px 21px;
            border-radius: 7px;
            font-weight: bold;
            transition: 0.25s;
        }

        .btn:hover {
            transform: translateY(-2px);
        }

        .btn-primary {
            color: var(--azul);
            background: var(--branco);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .btn-primary:hover {
            background: #e7f2ff;
        }

        .btn-outline {
            color: var(--branco);
            border: 1px solid var(--branco);
            background: rgba(255, 255, 255, 0.06);
        }

        .btn-outline:hover {
            background: rgba(255, 255, 255, 0.15);
        }

        .btn-register {
            color: var(--branco);
            background: var(--azul-medio);
        }

        .btn-register:hover {
            background: #084f91;
        }

        /* INDICADORES */

        .highlights {
            position: relative;
            z-index: 3;
            margin-top: -28px;
        }

        .highlight-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            background: var(--branco);
            border-radius: 12px;
            box-shadow: 0 8px 30px rgba(6, 59, 115, 0.09);
            overflow: hidden;
        }

        .highlight {
            padding: 25px 22px;
            text-align: center;
        }

        .highlight + .highlight {
            border-left: 1px solid #e5edf5;
        }

        .highlight strong {
            display: block;
            color: var(--azul);
            font-size: 17px;
            margin-bottom: 5px;
        }

        .highlight span {
            color: var(--texto-suave);
            font-size: 13px;
        }

        /* FUNCIONALIDADES */

        .section {
            padding: 80px 0;
        }

        .section-title {
            max-width: 700px;
            margin: 0 auto 42px;
            text-align: center;
        }

        .section-title .eyebrow {
            display: block;
            margin-bottom: 10px;
            color: var(--azul-medio);
            font-size: 12px;
            font-weight: bold;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        .section-title h2 {
            color: var(--azul);
            font-size: clamp(27px, 4vw, 35px);
            line-height: 1.25;
            margin-bottom: 14px;
        }

        .section-title p {
            color: var(--texto-suave);
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 23px;
        }

        .card {
            padding: 30px;
            background: var(--branco);
            border: 1px solid #e8eef5;
            border-top: 4px solid var(--azul-medio);
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.035);
            transition: transform 0.25s, box-shadow 0.25s;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 28px rgba(6, 59, 115, 0.09);
        }

        .card-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 54px;
            height: 54px;
            margin-bottom: 20px;
            border-radius: 12px;
            background: #e8f3ff;
            font-size: 25px;
        }

        .card h3 {
            color: var(--azul);
            margin-bottom: 12px;
            font-size: 19px;
        }

        .card p {
            color: var(--texto-suave);
            font-size: 15px;
        }

        /* COFRE DIGITAL */

        .cofre {
            padding: 75px 0;
            color: var(--branco);
            text-align: center;
            background: linear-gradient(135deg, var(--azul-escuro), var(--azul));
        }

        .cofre-content {
            max-width: 800px;
            margin: 0 auto;
        }

        .cofre-icon {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            width: 65px;
            height: 65px;
            margin-bottom: 20px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.12);
            font-size: 30px;
        }

        .cofre h2 {
            margin-bottom: 17px;
            font-size: clamp(27px, 4vw, 35px);
        }

        .cofre p {
            margin-bottom: 28px;
            color: #dcecff;
            line-height: 1.8;
        }

        /* CHAMADA PARA REGISTO */

        .register-section {
            padding: 65px 0;
            text-align: center;
        }

        .register-box {
            padding: 40px 25px;
            border: 1px solid #dbe8f5;
            border-radius: 14px;
            background: var(--branco);
        }

        .register-box h2 {
            margin-bottom: 12px;
            color: var(--azul);
            font-size: 28px;
        }

        .register-box p {
            max-width: 650px;
            margin: 0 auto 25px;
            color: var(--texto-suave);
        }

        /* RODAPÉ */

        footer {
            padding: 28px 0;
            color: #b9d3eb;
            background: var(--azul-escuro);
            text-align: center;
            font-size: 13px;
        }

        footer strong {
            color: var(--branco);
        }

        footer a {
            color: var(--azul-claro);
        }

        .footer-credit {
            margin-top: 7px;
        }

        /* ACESSIBILIDADE */

        a:focus-visible {
            outline: 3px solid #ffbf47;
            outline-offset: 3px;
        }

        /* RESPONSIVIDADE */

        @media (max-width: 900px) {
            .cards {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .hero {
                min-height: 490px;
            }

            .hero-content {
                margin-left: 5%;
            }

            .nav-container {
                flex-direction: column;
                gap: 14px;
            }

            .highlight-grid {
                grid-template-columns: 1fr;
            }

            .highlight + .highlight {
                border-left: 0;
                border-top: 1px solid #e5edf5;
            }
        }

        @media (max-width: 600px) {
            .container {
                width: 90%;
            }

            .nav-links {
                width: 100%;
                justify-content: center;
                gap: 6px;
            }

            .nav-link {
                padding: 9px 10px;
                font-size: 13px;
            }

            .hero {
                min-height: 530px;
            }

            .hero-content {
                width: 90%;
                margin: 0 auto;
                padding: 65px 0;
            }

            .hero-overlay {
                background: rgba(4, 41, 79, 0.88);
            }

            .hero p {
                font-size: 16px;
            }

            .buttons {
                flex-direction: column;
            }

            .btn {
                width: 100%;
                text-align: center;
            }

            .section {
                padding: 60px 0;
            }

            .cards {
                grid-template-columns: 1fr;
            }

            .card {
                padding: 25px;
            }

            .cofre {
                padding: 60px 0;
            }

            .register-box h2 {
                font-size: 24px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            html {
                scroll-behavior: auto;
            }

            *,
            *::before,
            *::after {
                transition: none !important;
            }
        }
    </style>
</head>

<body>

    <!-- CABEÇALHO -->
    <header class="navbar">
        <div class="container nav-container">

            <a href="{{ url('/') }}" class="logo" aria-label="Página inicial do SNRP">
                SNR<span>P</span>
                <small>SISTEMA DE REGISTO PATRIMONIAL</small>
            </a>

            <nav class="nav-links" aria-label="Navegação principal">
                <a class="nav-link" href="{{ route('consulta.publica') }}">
                    Consulta pública
                </a>

                <a class="nav-link nav-login" href="{{ route('login') }}">
                    Entrar
                </a>

                <a class="nav-link nav-register" href="{{ route('register') }}">
                    Criar conta
                </a>
            </nav>

        </div>
    </header>

    <main>

        <!-- BANNER PRINCIPAL -->
        <section class="hero">

            <img
                src="{{ asset('images/banner-snrp.jpg') }}"
                alt=""
                class="hero-image"
                fetchpriority="high"
            >

            <div class="hero-overlay"></div>

            <div class="hero-content">

                <span class="hero-label">
                    Plataforma digital patrimonial
                </span>

                <h1>
                    Sistema Nacional de
                    <span>Registo Patrimonial</span>
                </h1>

                <p>
                    Uma plataforma digital destinada ao registo,
                    organização, identificação e consulta de bens
                    patrimoniais, promovendo uma gestão mais organizada
                    das informações.
                </p>

                <div class="buttons">

                    <a
                        href="{{ route('consulta.publica') }}"
                        class="btn btn-primary"
                    >
                        Consultar património
                    </a>

                    <a
                        href="{{ route('login') }}"
                        class="btn btn-outline"
                    >
                        Aceder ao sistema
                    </a>

                    <a
                        href="{{ route('register') }}"
                        class="btn btn-register"
                    >
                        Criar conta
                    </a>

                </div>

            </div>
        </section>

        <!-- DESTAQUES -->
        <section class="highlights container" aria-label="Destaques do sistema">

            <div class="highlight-grid">

                <div class="highlight">
                    <strong>Registo organizado</strong>
                    <span>Informações patrimoniais estruturadas</span>
                </div>

                <div class="highlight">
                    <strong>Consulta pública</strong>
                    <span>Acesso à funcionalidade de consulta</span>
                </div>

                <div class="highlight">
                    <strong>Identificação patrimonial</strong>
                    <span>Códigos para identificar os bens registados</span>
                </div>

            </div>

        </section>

        <!-- FUNCIONALIDADES -->
        <section class="section" id="funcionalidades">

            <div class="container">

                <div class="section-title">
                    <span class="eyebrow">Funcionalidades</span>

                    <h2>Gestão patrimonial integrada</h2>

                    <p>
                        Ferramentas para organizar os registos,
                        acompanhar informações e facilitar a consulta
                        dos bens patrimoniais.
                    </p>
                </div>

                <div class="cards">

                    <article class="card">
                        <div class="card-icon" aria-hidden="true">🏠</div>

                        <h3>Patrimónios</h3>

                        <p>
                            Registo e organização de casas, terrenos,
                            viaturas e outros bens patrimoniais.
                        </p>
                    </article>

                    <article class="card">
                        <div class="card-icon" aria-hidden="true">👤</div>

                        <h3>Pessoas</h3>

                        <p>
                            Cadastro de cidadãos e proprietários,
                            com associação aos respectivos bens.
                        </p>
                    </article>

                    <article class="card">
                        <div class="card-icon" aria-hidden="true">🔄</div>

                        <h3>Transferências</h3>

                        <p>
                            Registo e acompanhamento do histórico
                            de transferências patrimoniais.
                        </p>
                    </article>

                    <article class="card">
                        <div class="card-icon" aria-hidden="true">🏢</div>

                        <h3>Instituições</h3>

                        <p>
                            Organização dos registos relacionados
                            com instituições existentes no sistema.
                        </p>
                    </article>

                    <article class="card">
                        <div class="card-icon" aria-hidden="true">📄</div>

                        <h3>Documentos e certificados</h3>

                        <p>
                            Consulta dos documentos patrimoniais
                            disponibilizados pelo sistema.
                        </p>
                    </article>

                    <article class="card">
                        <div class="card-icon" aria-hidden="true">🔎</div>

                        <h3>Consulta patrimonial</h3>

                        <p>
                            Acesso à consulta pública para pesquisar
                            informações disponibilizadas sobre bens.
                        </p>
                    </article>

                </div>
            </div>
        </section>

        <!-- COFRE PATRIMONIAL DIGITAL -->
        <section class="cofre">

            <div class="container cofre-content">

                <div class="cofre-icon" aria-hidden="true">🔐</div>

                <h2>Cofre Patrimonial Digital</h2>

                <p>
                    O SNRP centraliza informações patrimoniais numa
                    plataforma digital, facilitando a organização,
                    a identificação e o acompanhamento dos bens
                    registados, de acordo com as permissões de acesso
                    e as funcionalidades disponíveis.
                </p>

                <a
                    href="{{ route('consulta.publica') }}"
                    class="btn btn-primary"
                >
                    Aceder à consulta pública
                </a>

            </div>

        </section>

        <!-- REGISTO DE CIDADÃOS -->
        <section class="register-section">

            <div class="container">

                <div class="register-box">

                    <h2>Pretende criar uma conta?</h2>

                    <p>
                        Registe-se para solicitar acesso ao sistema.
                        A activação da conta poderá depender da
                        aprovação administrativa.
                    </p>

                    <a
                        href="{{ route('register') }}"
                        class="btn btn-register"
                    >
                        Criar conta agora
                    </a>

                </div>

            </div>

        </section>

    </main>

    <!-- RODAPÉ -->
    <footer>
        <div class="container">

            <p>
                &copy; {{ date('Y') }}
                <strong>SNRP</strong> -
                Sistema Nacional de Registo Patrimonial.
                Todos os direitos reservados.
            </p>

            <p class="footer-credit">
                Designed by
                <strong>Infotokes Designer</strong>
                ||
                <a href="https://www.infotokes.it.ao" target="_blank" rel="noopener noreferrer">
                    www.infotokes.it.ao
                </a>
            </p>

        </div>
    </footer>

</body>
</html>