<?php
$nome = "Paulo Márcio Quitenda Alexandre";
$cargo = "Gestor de TI · Consultor ERP Primavera · Engenheiro de Software";
$idade = "36 anos";
$nacionalidade = "Angolana";
$endereco = "Centralidade do Kilamba, Quarteirão G, Prédio 17, APT.";
$email = "paulo.alexandre.ao@hotmail.com";
$telefone = "(+244) 922 708 817";
$linkedin = "paulo-alexandre";
$linkedinUrl = "https://www.linkedin.com/in/paulo-alexandre";
?>
<!DOCTYPE html>
<html lang="pt">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title><?= htmlspecialchars($nome) ?> — Currículo</title>
<meta name="description" content="Currículo de <?= htmlspecialchars($nome) ?> — <?= htmlspecialchars($cargo) ?>." />
<meta property="og:title" content="<?= htmlspecialchars($nome) ?> — Currículo" />
<meta property="og:description" content="<?= htmlspecialchars($cargo) ?>" />
<meta property="og:type" content="profile" />
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css" />
</head>
<body>

<header class="hero">
  <div class="hero-inner">
    <div class="avatar">
      <img src="paulo.jpg" alt="<?= htmlspecialchars($nome) ?>" />
    </div>
    <div class="hero-text">
      <p class="eyebrow">Currículo Profissional</p>
      <h1><?= htmlspecialchars($nome) ?></h1>
      <p class="tagline"><?= htmlspecialchars($cargo) ?></p>
      <ul class="hero-meta">
        <li><span>Idade</span><?= htmlspecialchars($idade) ?></li>
        <li><span>Nacionalidade</span><?= htmlspecialchars($nacionalidade) ?></li>
        <li><span>Endereço</span><?= htmlspecialchars($endereco) ?></li>
      </ul>
    </div>
  </div>
</header>

<main class="wrap">

  <section class="contact-bar">
    <a href="mailto:<?= $email ?>"><strong>E-mail</strong><span><?= $email ?></span></a>
    <a href="tel:+244922708817"><strong>Telefone</strong><span><?= $telefone ?></span></a>
    <a href="<?= $linkedinUrl ?>" target="_blank" rel="noopener"><strong>LinkedIn</strong><span><?= $linkedin ?></span></a>
  </section>

  <section class="block">
    <h2>Objetivo</h2>
    <p class="lead">
      Pretendo sempre dar o meu melhor para a empresa na qual me candidato,
      a fim de contribuir positivamente na produção e crescimento da mesma.
    </p>
  </section>

  <section class="block">
    <h2>Projeto de Destaque</h2>
    <div class="card">
      <h3>UenjiBox</h3>
      <p>Desenvolvedor do software <strong>UenjiBox</strong> — Sistema de Gestão de Vendas e Stock.</p>
    </div>
  </section>

  <section class="block">
    <h2>Experiência Profissional</h2>

    <article class="job">
      <div class="job-side">
        <p class="company">Grupo Boavida</p>
        <p class="period">Jun. 2023 — Presente</p>
      </div>
      <div class="job-body">
        <h3>Gestor do Departamento de Sistemas (BPM)</h3>
        <ul>
          <li>Adequação dos sistemas às necessidades estratégicas da alta gestão.</li>
          <li>Identificação de oportunidades de transformação digital para eficiência, competitividade e experiência do cliente.</li>
          <li>Garantia de conformidade legal e fiscal nos sistemas, submissão de reports e prevenção de incumprimentos.</li>
          <li>Gestão de projetos de TI, arquitetura de servidores e boas práticas de governança de TI.</li>
          <li>Elaboração e acompanhamento do plano estratégico do sector de tecnologia/sistemas.</li>
          <li>Liderança de uma equipa de 8 desenvolvedores nos principais sistemas (Muxima, Primavera e soluções verticais).</li>
        </ul>
      </div>
    </article>

    <article class="job">
      <div class="job-side">
        <p class="company">Grupo Boavida</p>
        <p class="period">Jun. 2022 — Jun. 2023</p>
      </div>
      <div class="job-body">
        <h3>Gerente do Departamento de Sistemas (BPM)</h3>
        <ul>
          <li>Garantia da operacionalidade dos sistemas de gestão.</li>
          <li>Gestão integrada das diversas áreas de negócio e adequação dos sistemas aos processos internos das empresas do Grupo.</li>
          <li>Gestão do ERP Primavera: manutenção, implementação, migração de versões e extensibilidade.</li>
          <li>Desenvolvimento de sistemas com foco na sistematização de processos manuais no âmbito da transformação digital.</li>
          <li>Modernização dos core business do Grupo: construção e gestão de obras, marcenaria, condomínios, capital humano, financeiro, jurídico e compliance.</li>
          <li>Gestão de versões, migração de sistemas e relacionamento com fornecedores.</li>
        </ul>
      </div>
    </article>

    <article class="job">
      <div class="job-side">
        <p class="company">Grupo Boavida</p>
        <p class="period">Fev. 2020 — Jun. 2022</p>
      </div>
      <div class="job-body">
        <h3>Técnico de ERP Primavera</h3>
        <ul>
          <li>Instalação do ERP Primavera client/servidor, atualização de builds e gestão de licenciamento.</li>
          <li>Migração entre versões do produto e atualização de extensibilidades (v9 à v10).</li>
          <li>Migração de desenvolvimentos de extensibilidade de VBA para C#.</li>
          <li>Desenho de relatórios, parametrizações de mapas, listas e funções de utilizador.</li>
          <li>Levantamento de requisitos e parametrização dos módulos: Inventário, Vendas, Compras, Tesouraria, RH, Contabilidade, Construction, Equipamentos e Ativos, Office Extension.</li>
          <li>Gestão de manutenção, performance e desempenho da base de dados SQL Server.</li>
          <li>Gestão de exercícios e desenvolvimentos em VBA, VB.NET e C#.</li>
        </ul>
      </div>
    </article>

    <article class="job">
      <div class="job-side">
        <p class="company">Premier Bet Angola — Primeira Aposta Lda</p>
        <p class="period">Mai. — Dez. 2020</p>
      </div>
      <div class="job-body">
        <h3>Técnico / Gerente de TI — Departamento de Manutenção</h3>
        <ul>
          <li>Suporte transversal, manutenção e configuração de terminais POS TPM-TS7.</li>
          <li>Instalação de infraestrutura de redes, novas lojas e configuração de jogos virtuais.</li>
          <li>Formação de novos agentes e equipa de IT.</li>
          <li>Suporte funcional aos clientes na validação de resultados de jogos.</li>
          <li>Gestão de compras e aquisição de equipamentos informáticos.</li>
          <li>Suporte ao ERP Primavera.</li>
        </ul>
      </div>
    </article>

    <article class="job">
      <div class="job-side">
        <p class="company">Websol Consultoria</p>
        <p class="period">2015 — Mai. 2017</p>
      </div>
      <div class="job-body">
        <h3>Consultor de Sistemas</h3>
        <ul>
          <li>Consultoria em Odoo ERP e ERP Primavera: análise de requisitos, implementação, formação e suporte a clientes.</li>
          <li>Áreas: Vendas, Compras, Stock, Tesouraria, Contabilidade e Saúde.</li>
          <li>Gestão da produção gráfica de elementos de identidade visual empresarial e aquisição de matéria prima.</li>
        </ul>
      </div>
    </article>

    <article class="job">
      <div class="job-side">
        <p class="company">Primavera BSS — Business Soft Solution</p>
        <p class="period">Mar. 2013 — Mai. 2015</p>
      </div>
      <div class="job-body">
        <h3>Consultor Primavera</h3>
        <ul>
          <li>Instalação base do ERP Primavera client-servidor, implementação, suporte e formação de utilizadores finais.</li>
          <li>Desenvolvimentos específicos de extensibilidade Primavera em VBA.</li>
          <li>Gestão de builds e correção de anomalias pós-migração entre versões.</li>
          <li>Customização de mapas em Crystal Reports e criação de funções de utilizador.</li>
          <li>Análise de requisitos e implementação dos módulos Inventário, Vendas, Compras, Tesouraria, RH, Contabilidade, Produção e Office Extension (v8.10 e v9).</li>
          <li>Projetos de referência: ZEE-Sonangol, BIOCOM, ENDIAMA, FCKS-SUMBE, TECNIMED.</li>
          <li>Especialista em instalação de produtos Primavera.</li>
        </ul>
      </div>
    </article>

    <article class="job">
      <div class="job-side">
        <p class="company">Uenji Muditu, Lda</p>
        <p class="period">2010 — Mar. 2013</p>
      </div>
      <div class="job-body">
        <h3>Técnico de Informática — Departamento de TI</h3>
        <ul>
          <li>Manutenção de computadores, helpdesk e instalação de redes cabeadas e Wi-Fi.</li>
          <li>Desenvolvimento do sistema de gestão comercial <strong>PAM – Comercial</strong>.</li>
          <li>Gestão de domínio, hospedagem web e contas de e-mail internas e de clientes.</li>
          <li>Desenvolvimento do sistema <strong>UenjiBox</strong> em VB.NET com MySQL Server e Reports View.</li>
          <li>Competências: gestão de websites, e-mails corporativos, Outlook, hardware, redes, pacote Office, formação, análise de requisitos e gestão de versões.</li>
        </ul>
      </div>
    </article>
  </section>

  <section class="block two-col">
    <div>
      <h2>Formação Académica</h2>
      <div class="card">
        <h3>Licenciatura em Engenharia Informática</h3>
        <p class="muted">ISTA — Instituto Superior Técnico de Angola · 2014</p>
        <p>Especialidade em Desenvolvimento de Software.</p>
      </div>
      <div class="card">
        <h3>Técnico Médio de Informática</h3>
        <p class="muted">Ensino Médio · 2008</p>
        <p>Curso de Informática Geral.</p>
      </div>
    </div>

    <div>
      <h2>Formações Complementares</h2>
      <ul class="pill-list">
        <li>Tecnólogo de Desenvolvimento de Software — Faculdade AIEC (2º período, 2020)</li>
        <li>Inglês Pré-Elementar — Centro São Domingos</li>
        <li>SCORE ERP Primavera V8.10 e V9.15 (Vendas, Compras, Inventário, RH, Contabilidade, Produção, Construction, Office Extensions, MIP, SQL, VBA)</li>
        <li>MIP — Metodologia de Implementação Primavera</li>
        <li>Agregação Pedagógica — Curso Básico</li>
        <li>VB.NET + MySQL — Desenvolvimento de aplicações Windows</li>
        <li>Gestão de Projetos & Governança de TI</li>
        <li>Gestão de Equipas</li>
        <li>RH Estratégico</li>
        <li>Perfil Comportamental</li>
      </ul>
    </div>
  </section>

  <section class="block">
    <h2>Perfil & Competências Técnicas</h2>

    <div class="skills-grid">
      <div class="skill-card">
        <h3>Gestão de TI</h3>
        <ul>
          <li>Instalação e gestão de servidores Windows.</li>
          <li>Configuração de domínio e Active Directory.</li>
          <li>Domínios web, e-mail corporativo e Outlook.</li>
          <li>Helpdesk, S.O., Pacote Office, impressoras em rede.</li>
          <li>Manutenção de hardware, redes cabeadas e Wi-Fi.</li>
          <li>Gestão de equipas de IT.</li>
        </ul>
      </div>

      <div class="skill-card">
        <h3>Consultoria ERP Primavera</h3>
        <ul>
          <li>Instalação e configuração base do ERP Primavera.</li>
          <li>Parametrização de Vendas, Compras, RH, Tesouraria, Contabilidade e Construction.</li>
          <li>Criação de fluxos e documentos financeiros e integração à contabilidade.</li>
          <li>Desenvolvimento de mapas em Crystal Reports.</li>
          <li>Criação de listas e funções de utilizador.</li>
          <li>Extensibilidade em VBA, VB.NET e C#.</li>
          <li>MS SQL Server: queries, triggers e procedures.</li>
          <li>Administração: abertura de ano, gestão de exercício e séries.</li>
          <li>Fluxos documentais na logística e suporte ao módulo Construction.</li>
          <li>Formação, helpdesk e migração de versões.</li>
        </ul>
      </div>
    </div>
  </section>

  <footer class="foot">
    <p>© <?= date('Y') ?> <?= htmlspecialchars($nome) ?> · Luanda, Angola</p>
  </footer>
</main>

</body>
</html>
