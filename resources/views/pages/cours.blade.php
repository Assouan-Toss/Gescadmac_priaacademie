<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Cours de langues</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background: #f2f2f2;
            line-height: 1.6;
        }
        nav {
            margin-bottom: 20px;
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }
        nav button {
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            background-color: #4a90e2;
            color: white;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        nav button:hover, nav button.active {
            background-color: #357ABD;
        }
        section {
            background: white;
            padding: 20px;
            border-radius: 6px;
            display: none;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        section.active {
            display: block;
        }
        h2 {
            margin-top: 0;
            color: #333;
            border-bottom: 2px solid #4a90e2;
            padding-bottom: 10px;
        }
        .course-image {
            width: 100%;
            max-width: 400px;
            height: auto;
            border-radius: 6px;
            margin: 15px 0;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .session {
            margin: 25px 0;
            padding: 15px;
            background-color: #f9f9f9;
            border-radius: 6px;
            border-left: 4px solid #4a90e2;
        }
        .session h3 {
            color: #357ABD;
            margin-top: 0;
        }
        .session-content {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            align-items: flex-start;
        }
        .session-text {
            flex: 1;
            min-width: 300px;
        }
        .session-image {
            flex: 0 0 auto;
            max-width: 300px;
        }
        .session-image img {
            width: 100%;
            border-radius: 6px;
        }
        .lesson-list {
            padding-left: 20px;
        }
        .lesson-list li {
            margin-bottom: 8px;
        }
        .back-button {
            display: inline-block;
            padding: 10px 15px;
            background-color: #6c757d;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            transition: background-color 0.3s ease;
        }
        .back-button:hover {
            background-color: #5a6268;
        }
        .course-intro {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            align-items: center;
            margin-bottom: 20px;
        }
        .course-intro-text {
            flex: 1;
            min-width: 300px;
        }
        .course-intro-image {
            flex: 0 0 auto;
        }
        .course-intro-image img {
            max-width: 300px;
            border-radius: 6px;
        }
        @media (max-width: 768px) {
            .session-content, .course-intro {
                flex-direction: column;
            }
            .session-image, .course-intro-image {
                max-width: 100%;
            }
        }

            button {
      background-color: #2d89ef;
      color: white;
      padding: 10px 15px;
      border: none;
      border-radius: 6px;
      font-size: 16px;
      cursor: pointer;
    }
    </style>
</head>
<body>

<a  class="buttom" href="/dashboard">Retour</a>
    <br><br>

    <nav>
        <button data-lang="anglais" class="active">Anglais</button>
        <button data-lang="espagnol">Espagnol</button>
        <button data-lang="allemand">Allemand</button>
        <button data-lang="italien">Italien</button>
        <button data-lang="portugais">Portugais</button>
        <button data-lang="chinois">Chinois</button>
        <button data-lang="japonais">Japonais</button>
        <button data-lang="russe">Russe</button>
        <button data-lang="arabe">Arabe</button>
        <button data-lang="francais">Français</button>
    </nav>

    <main>
        <!-- Cours d'anglais -->
        <section id="anglais" class="active">
            <div class="course-intro">
                <div class="course-intro-text">
                    <h2>Cours d'Anglais</h2>
                    <p>Bienvenue dans le cours d'anglais. Ici, vous apprendrez les bases et la grammaire de cette langue internationale.</p>
                </div>
                <div class="course-intro-image">
                    <img src="https://images.unsplash.com/photo-1523240795612-9a054b0db644?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60" alt="Cours d'anglais">
                </div>
            </div>
            
            <div class="session">
                <h3>Session 1: Bases de l'anglais</h3>
                <div class="session-content">
                    <div class="session-text">
                        <p>Dans cette session, nous allons découvrir les fondamentaux de la langue anglaise.</p>
                        <ul class="lesson-list">
                            <li>L'alphabet anglais et la prononciation</li>
                            <li>Les salutations et présentations de base</li>
                            <li>Les articles définis et indéfinis</li>
                            <li>Le verbe "to be" au présent</li>
                        </ul>
                    </div>
                    <div class="session-image">
                        <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60" alt="Session 1 anglais">
                    </div>
                </div>
            </div>
            
            <div class="session">
                <h3>Session 2: Grammaire essentielle</h3>
                <div class="session-content">
                    <div class="session-text">
                        <p>Approfondissez votre connaissance de la grammaire anglaise.</p>
                        <ul class="lesson-list">
                            <li>Les pronoms personnels et possessifs</li>
                            <li>La formation du pluriel des noms</li>
                            <li>Les prépositions de lieu et de temps</li>
                            <li>Les adjectifs et leur position</li>
                        </ul>
                    </div>
                    <div class="session-image">
                        <img src="https://images.unsplash.com/photo-1513542789411-b6a5d4f31634?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60" alt="Session 2 anglais">
                    </div>
                </div>
            </div>
            
            <div class="session">
                <h3>Session 3: Communication quotidienne</h3>
                <div class="session-content">
                    <div class="session-text">
                        <p>Apprenez à communiquer dans des situations de la vie quotidienne.</p>
                        <ul class="lesson-list">
                            <li>Demander et donner des informations</li>
                            <li>Exprimer ses préférences et opinions</li>
                            <li>Faire des courses et commander au restaurant</li>
                            <li>Parler de ses loisirs et activités</li>
                        </ul>
                    </div>
                    <div class="session-image">
                        <img src="https://images.unsplash.com/photo-1549924231-f129b911e442?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60" alt="Session 3 anglais">
                    </div>
                </div>
            </div>
        </section>

        <!-- Cours d'espagnol -->
        <section id="espagnol">
            <div class="course-intro">
                <div class="course-intro-text">
                    <h2>Cours d'Espagnol</h2>
                    <p>Bienvenue dans le cours d'espagnol. Apprenez le vocabulaire et les phrases essentielles de cette langue passionnante.</p>
                </div>
                <div class="course-intro-image">
                    <img src="https://images.unsplash.com/photo-1519861155730-0a1d6d4ebf02?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60" alt="Cours d'espagnol">
                </div>
            </div>
            
            <div class="session">
                <h3>Session 1: Introduction à l'espagnol</h3>
                <div class="session-content">
                    <div class="session-text">
                        <p>Découvrez les bases de la langue espagnole.</p>
                        <ul class="lesson-list">
                            <li>L'alphabet et la prononciation</li>
                            <li>Salutations et présentations</li>
                            <li>Les articles définis et indéfinis</li>
                            <li>Les verbes ser et estar</li>
                        </ul>
                    </div>
                    <div class="session-image">
                        <img src="https://images.unsplash.com/photo-1582719471384-894fbb16e074?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60" alt="Session 1 espagnol">
                    </div>
                </div>
            </div>
            
            <div class="session">
                <h3>Session 2: Grammaire et conjugaison</h3>
                <div class="session-content">
                    <div class="session-text">
                        <p>Approfondissez votre connaissance de la grammaire espagnole.</p>
                        <ul class="lesson-list">
                            <li>Les pronoms personnels</li>
                            <li>La conjugaison des verbes réguliers au présent</li>
                            <li>Les adjectifs possessifs</li>
                            <li>La formation du pluriel</li>
                        </ul>
                    </div>
                    <div class="session-image">
                        <img src="https://images.unsplash.com/photo-1517077304055-6e89abbf09b0?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60" alt="Session 2 espagnol">
                    </div>
                </div>
            </div>
            
            <div class="session">
                <h3>Session 3: Communication pratique</h3>
                <div class="session-content">
                    <div class="session-text">
                        <p>Apprenez à communiquer dans des situations quotidiennes.</p>
                        <ul class="lesson-list">
                            <li>Demander son chemin</li>
                            <li>Commander au restaurant</li>
                            <li>Faire des achats</li>
                            <li>Exprimer ses préférences</li>
                        </ul>
                    </div>
                    <div class="session-image">
                        <img src="https://images.unsplash.com/photo-1533750349088-cd871a92f312?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60" alt="Session 3 espagnol">
                    </div>
                </div>
            </div>
        </section>

        <!-- Cours d'allemand -->
        <section id="allemand">
            <div class="course-intro">
                <div class="course-intro-text">
                    <h2>Cours d'Allemand</h2>
                    <p>Bienvenue dans le cours d'allemand. Découvrez la prononciation et les conjugaisons de cette langue structurée.</p>
                </div>
                <div class="course-intro-image">
                    <img src="https://images.unsplash.com/photo-1467269204594-9661b134dd2b?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60" alt="Cours d'allemand">
                </div>
            </div>
            
            <div class="session">
                <h3>Session 1: Bases de l'allemand</h3>
                <div class="session-content">
                    <div class="session-text">
                        <p>Introduction aux fondamentaux de la langue allemande.</p>
                        <ul class="lesson-list">
                            <li>L'alphabet et les sons spécifiques</li>
                            <li>Les articles définis et indéfinis</li>
                            <li>Les pronoms personnels</li>
                            <li>Les verbes sein et haben</li>
                        </ul>
                    </div>
                    <div class="session-image">
                        <img src="https://images.unsplash.com/photo-1546410531-bb4caa6b424d?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60" alt="Session 1 allemand">
                    </div>
                </div>
            </div>
            
            <div class="session">
                <h3>Session 2: Grammaire allemande</h3>
                <div class="session-content">
                    <div class="session-text">
                        <p>Découvrez les spécificités de la grammaire allemande.</p>
                        <ul class="lesson-list">
                            <li>Les cas nominatif, accusatif et datif</li>
                            <li>La conjugaison des verbes réguliers</li>
                            <li>Les adjectifs possessifs</li>
                            <li>La négation avec "nicht" et "kein"</li>
                        </ul>
                    </div>
                    <div class="session-image">
                        <img src="https://images.unsplash.com/photo-1527689361190-bcfc908e8627?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60" alt="Session 2 allemand">
                    </div>
                </div>
            </div>
            
            <div class="session">
                <h3>Session 3: Communication en allemand</h3>
                <div class="session-content">
                    <div class="session-text">
                        <p>Apprenez à communiquer dans diverses situations.</p>
                        <ul class="lesson-list">
                            <li>Se présenter et parler de soi</li>
                            <li>Demander des informations</li>
                            <li>Exprimer ses goûts et préférences</li>
                            <li>Parler de ses activités quotidiennes</li>
                        </ul>
                    </div>
                    <div class="session-image">
                        <img src="https://images.unsplash.com/photo-1516487106395-f3d756d2d853?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60" alt="Session 3 allemand">
                    </div>
                </div>
            </div>
        </section>

        <!-- Cours d'italien -->
        <section id="italien">
            <div class="course-intro">
                <div class="course-intro-text">
                    <h2>Cours d'Italien</h2>
                    <p>Bienvenue dans le cours d'italien. Familiarisez-vous avec la culture et la langue italienne.</p>
                </div>
                <div class="course-intro-image">
                    <img src="https://images.unsplash.com/photo-1515542622106-78bda8ba0e5b?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60" alt="Cours d'italien">
                </div>
            </div>
            
            <div class="session">
                <h3>Session 1: Introduction à l'italien</h3>
                <div class="session-content">
                    <div class="session-text">
                        <p>Découvrez les bases de la langue italienne.</p>
                        <ul class="lesson-list">
                            <li>L'alphabet et la prononciation</li>
                            <li>Les salutations et présentations</li>
                            <li>Les articles définis et indéfinis</li>
                            <li>Les verbes essere et avere</li>
                        </ul>
                    </div>
                    <div class="session-image">
                        <img src="https://images.unsplash.com/photo-1534447677768-be436bb09401?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60" alt="Session 1 italien">
                    </div>
                </div>
            </div>
            
            <div class="session">
                <h3>Session 2: Grammaire italienne</h3>
                <div class="session-content">
                    <div class="session-text">
                        <p>Approfondissez votre connaissance de la grammaire italienne.</p>
                        <ul class="lesson-list">
                            <li>Les pronoms personnels</li>
                            <li>La conjugaison des verbes réguliers</li>
                            <li>Les adjectifs possessifs</li>
                            <li>La formation du pluriel</li>
                        </ul>
                    </div>
                    <div class="session-image">
                        <img src="https://images.unsplash.com/photo-1529260830199-42c24126f198?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60" alt="Session 2 italien">
                    </div>
                </div>
            </div>
            
            <div class="session">
                <h3>Session 3: Communication en italien</h3>
                <div class="session-content">
                    <div class="session-text">
                        <p>Apprenez à communiquer dans des situations quotidiennes.</p>
                        <ul class="lesson-list">
                            <li>Demander des informations</li>
                            <li>Commander au restaurant</li>
                            <li>Faire des achats</li>
                            <li>Parler de ses loisirs</li>
                        </ul>
                    </div>
                    <div class="session-image">
                        <img src="https://images.unsplash.com/photo-1556911220-bff31c812dba?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60" alt="Session 3 italien">
                    </div>
                </div>
            </div>
        </section>

        <!-- Cours de portugais -->
        <section id="portugais">
            <div class="course-intro">
                <div class="course-intro-text">
                    <h2>Cours de Portugais</h2>
                    <p>Bienvenue dans le cours de portugais. Apprenez à parler et écrire le portugais.</p>
                </div>
                <div class="course-intro-image">
                    <img src="https://images.unsplash.com/photo-1518837695005-2083093ee35b?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60" alt="Cours de portugais">
                </div>
            </div>
            
            <div class="session">
                <h3>Session 1: Introduction au portugais</h3>
                <div class="session-content">
                    <div class="session-text">
                        <p>Découvrez les bases de la langue portugaise.</p>
                        <ul class="lesson-list">
                            <li>L'alphabet et la prononciation</li>
                            <li>Les salutations et présentations</li>
                            <li>Les articles définis et indéfinis</li>
                            <li>Les verbes ser et estar</li>
                        </ul>
                    </div>
                    <div class="session-image">
                        <img src="https://images.unsplash.com/photo-1483729558449-99ef09a8c325?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60" alt="Session 1 portugais">
                    </div>
                </div>
            </div>
            
            <div class="session">
                <h3>Session 2: Grammaire portugaise</h3>
                <div class="session-content">
                    <div class="session-text">
                        <p>Approfondissez votre connaissance de la grammaire portugaise.</p>
                        <ul class="lesson-list">
                            <li>Les pronoms personnels</li>
                            <li>La conjugaison des verbes réguliers</li>
                            <li>Les adjectifs possessifs</li>
                            <li>La formation du pluriel</li>
                        </ul>
                    </div>
                    <div class="session-image">
                        <img src="https://images.unsplash.com/photo-1506905925346-21bda4d32df4?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60" alt="Session 2 portugais">
                    </div>
                </div>
            </div>
            
            <div class="session">
                <h3>Session 3: Communication en portugais</h3>
                <div class="session-content">
                    <div class="session-text">
                        <p>Apprenez à communiquer dans des situations quotidiennes.</p>
                        <ul class="lesson-list">
                            <li>Demander des informations</li>
                            <li>Commander au restaurant</li>
                            <li>Faire des achats</li>
                            <li>Exprimer ses préférences</li>
                        </ul>
                    </div>
                    <div class="session-image">
                        <img src="https://images.unsplash.com/photo-1516483638261-f4dbaf036963?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60" alt="Session 3 portugais">
                    </div>
                </div>
            </div>
        </section>

        <!-- Cours de chinois -->
        <section id="chinois">
            <div class="course-intro">
                <div class="course-intro-text">
                    <h2>Cours de Chinois</h2>
                    <p>Bienvenue dans le cours de chinois. Initiez-vous aux caractères et à la prononciation tonale.</p>
                </div>
                <div class="course-intro-image">
                    <img src="https://images.unsplash.com/photo-1535551951406-a19828b0a76b?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60" alt="Cours de chinois">
                </div>
            </div>
            
            <div class="session">
                <h3>Session 1: Introduction au chinois</h3>
                <div class="session-content">
                    <div class="session-text">
                        <p>Découvrez les bases de la langue chinoise.</p>
                        <ul class="lesson-list">
                            <li>Le pinyin et les tons</li>
                            <li>Les salutations de base</li>
                            <li>Les nombres de 1 à 10</li>
                            <li>Les caractères fondamentaux</li>
                        </ul>
                    </div>
                    <div class="session-image">
                        <img src="https://images.unsplash.com/photo-1522383225653-ed111181a951?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60" alt="Session 1 chinois">
                    </div>
                </div>
            </div>
            
            <div class="session">
                <h3>Session 2: Grammaire chinoise</h3>
                <div class="session-content">
                    <div class="session-text">
                        <p>Approfondissez votre connaissance de la grammaire chinoise.</p>
                        <ul class="lesson-list">
                            <li>La structure de base de la phrase</li>
                            <li>Les particules modales</li>
                            <li>Les questions avec "ma" et "ne"</li>
                            <li>Les classificateurs</li>
                        </ul>
                    </div>
                    <div class="session-image">
                        <img src="https://images.unsplash.com/photo-1559056199-641a0ac8b55e?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60" alt="Session 2 chinois">
                    </div>
                </div>
            </div>
            
            <div class="session">
                <h3>Session 3: Communication en chinois</h3>
                <div class="session-content">
                    <div class="session-text">
                        <p>Apprenez à communiquer dans des situations quotidiennes.</p>
                        <ul class="lesson-list">
                            <li>Se présenter et parler de sa famille</li>
                            <li>Demander des informations</li>
                            <li>Faire des courses</li>
                            <li>Exprimer ses préférences</li>
                        </ul>
                    </div>
                    <div class="session-image">
                        <img src="https://images.unsplash.com/photo-1526478806334-5fd488fcaabc?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60" alt="Session 3 chinois">
                    </div>
                </div>
            </div>
        </section>

        <!-- Cours de japonais -->
        <section id="japonais">
            <div class="course-intro">
                <div class="course-intro-text">
                    <h2>Cours de Japonais</h2>
                    <p>Bienvenue dans le cours de japonais. Apprenez les hiragana, katakana et kanjis basiques.</p>
                </div>
                <div class="course-intro-image">
                    <img src="https://images.unsplash.com/photo-1528164344705-47542687000d?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60" alt="Cours de japonais">
                </div>
            </div>
            
            <div class="session">
                <h3>Session 1: Introduction au japonais</h3>
                <div class="session-content">
                    <div class="session-text">
                        <p>Découvrez les bases de la langue japonaise.</p>
                        <ul class="lesson-list">
                            <li>Les systèmes d'écriture: hiragana et katakana</li>
                            <li>Les salutations de base</li>
                            <li>La structure de la phrase</li>
                            <li>Les particules "wa" et "desu"</li>
                        </ul>
                    </div>
                    <div class="session-image">
                        <img src="https://images.unsplash.com/photo-1545569341-9eb8b30979d9?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60" alt="Session 1 japonais">
                    </div>
                </div>
            </div>
            
            <div class="session">
                <h3>Session 2: Grammaire japonaise</h3>
                <div class="session-content">
                    <div class="session-text">
                        <p>Approfondissez votre connaissance de la grammaire japonaise.</p>
                        <ul class="lesson-list">
                            <li>Les particules grammaticales</li>
                            <li>La conjugaison des verbes</li>
                            <li>Les adjectifs en "i" et "na"</li>
                            <li>Les formes de politesse</li>
                        </ul>
                    </div>
                    <div class="session-image">
                        <img src="https://images.unsplash.com/photo-1528360983277-13d401cdc186?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60" alt="Session 2 japonais">
                    </div>
                </div>
            </div>
            
            <div class="session">
                <h3>Session 3: Communication en japonais</h3>
                <div class="session-content">
                    <div class="session-text">
                        <p>Apprenez à communiquer dans des situations quotidiennes.</p>
                        <ul class="lesson-list">
                            <li>Se présenter et parler de soi</li>
                            <li>Demander des informations</li>
                            <li>Faire des achats</li>
                            <li>Exprimer ses préférences</li>
                        </ul>
                    </div>
                    <div class="session-image">
                        <img src="https://images.unsplash.com/photo-1493976040374-85c8e12f0c0e?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60" alt="Session 3 japonais">
                    </div>
                </div>
            </div>
        </section>

        <!-- Cours de russe -->
        <section id="russe">
            <div class="course-intro">
                <div class="course-intro-text">
                    <h2>Cours de Russe</h2>
                    <p>Bienvenue dans le cours de russe. Découvrez l'alphabet cyrillique et les bases grammaticales.</p>
                </div>
                <div class="course-intro-image">
                    <img src="https://images.unsplash.com/photo-1547448415-9ebc69696c61?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60" alt="Cours de russe">
                </div>
            </div>
            
            <div class="session">
                <h3>Session 1: Introduction au russe</h3>
                <div class="session-content">
                    <div class="session-text">
                        <p>Découvrez les bases de la langue russe.</p>
                        <ul class="lesson-list">
                            <li>L'alphabet cyrillique</li>
                            <li>Les salutations de base</li>
                            <li>La prononciation des sons spécifiques</li>
                            <li>Les verbes être et avoir</li>
                        </ul>
                    </div>
                    <div class="session-image">
                        <img src="https://images.unsplash.com/photo-1546410531-bb4caa6b424d?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60" alt="Session 1 russe">
                    </div>
                </div>
            </div>
            
            <div class="session">
                <h3>Session 2: Grammaire russe</h3>
                <div class="session-content">
                    <div class="session-text">
                        <p>Approfondissez votre connaissance de la grammaire russe.</p>
                        <ul class="lesson-list">
                            <li>Les cas grammaticaux</li>
                            <li>La conjugaison des verbes</li>
                            <li>Les adjectifs possessifs</li>
                            <li>La négation</li>
                        </ul>
                    </div>
                    <div class="session-image">
                        <img src="https://images.unsplash.com/photo-1540910419892-4a36d2c3266c?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60" alt="Session 2 russe">
                    </div>
                </div>
            </div>
            
            <div class="session">
                <h3>Session 3: Communication en russe</h3>
                <div class="session-content">
                    <div class="session-text">
                        <p>Apprenez à communiquer dans des situations quotidiennes.</p>
                        <ul class="lesson-list">
                            <li>Se présenter et parler de soi</li>
                            <li>Demander des informations</li>
                            <li>Faire des achats</li>
                            <li>Exprimer ses préférences</li>
                        </ul>
                    </div>
                    <div class="session-image">
                        <img src="https://images.unsplash.com/photo-1543349689-9a4d426bee8e?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60" alt="Session 3 russe">
                    </div>
                </div>
            </div>
        </section>

        <!-- Cours d'arabe -->
        <section id="arabe">
            <div class="course-intro">
                <div class="course-intro-text">
                    <h2>Cours d'Arabe</h2>
                    <p>Bienvenue dans le cours d'arabe. Familiarisez-vous avec l'écriture et les sons arabes.</p>
                </div>
                <div class="course-intro-image">
                    <img src="https://images.unsplash.com/photo-1516738901171-8eb4fc13bd20?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60" alt="Cours d'arabe">
                </div>
            </div>
            
            <div class="session">
                <h3>Session 1: Introduction à l'arabe</h3>
                <div class="session-content">
                    <div class="session-text">
                        <p>Découvrez les bases de la langue arabe.</p>
                        <ul class="lesson-list">
                            <li>L'alphabet arabe et sa calligraphie</li>
                            <li>Les salutations de base</li>
                            <li>La prononciation des sons spécifiques</li>
                            <li>Les chiffres de 1 à 10</li>
                        </ul>
                    </div>
                    <div class="session-image">
                        <img src="https://images.unsplash.com/photo-1565299624946-b28f40a0ca4b?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60" alt="Session 1 arabe">
                    </div>
                </div>
            </div>
            
            <div class="session">
                <h3>Session 2: Grammaire arabe</h3>
                <div class="session-content">
                    <div class="session-text">
                        <p>Approfondissez votre connaissance de la grammaire arabe.</p>
                        <ul class="lesson-list">
                            <li>La structure de la phrase</li>
                            <li>Les pronoms personnels</li>
                            <li>Les verbes au présent</li>
                            <li>La formation du pluriel</li>
                        </ul>
                    </div>
                    <div class="session-image">
                        <img src="https://images.unsplash.com/photo-1546410531-bb4caa6b424d?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60" alt="Session 2 arabe">
                    </div>
                </div>
            </div>
            
            <div class="session">
                <h3>Session 3: Communication en arabe</h3>
                <div class="session-content">
                    <div class="session-text">
                        <p>Apprenez à communiquer dans des situations quotidiennes.</p>
                        <ul class="lesson-list">
                            <li>Se présenter et parler de sa famille</li>
                            <li>Demander des informations</li>
                            <li>Faire des achats</li>
                            <li>Exprimer ses préférences</li>
                        </ul>
                    </div>
                    <div class="session-image">
                        <img src="https://images.unsplash.com/photo-1540910419892-4a36d2c3266c?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60" alt="Session 3 arabe">
                    </div>
                </div>
            </div>
        </section>

        <!-- Cours de français -->
        <section id="francais">
            <div class="course-intro">
                <div class="course-intro-text">
                    <h2>Cours de Français</h2>
                    <p>Bienvenue dans le cours de français. Apprenez les bases de cette belle langue et sa grammaire.</p>
                </div>
                <div class="course-intro-image">
                    <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60" alt="Cours de français">
                </div>
            </div>
            
            <div class="session">
                <h3>Session 1: Niveau Débutant (A1-A2)</h3>
                <div class="session-content">
                    <div class="session-text">
                        <p>Découvrez les bases de la langue française.</p>
                        <ul class="lesson-list">
                            <li>Alphabet et prononciation</li>
                            <li>Salutations et présentations</li>
                            <li>Les articles définis et indéfinis</li>
                            <li>Les verbes être, avoir, aller, faire</li>
                            <li>La négation : ne ... pas</li>
                            <li>Vocabulaire essentiel : famille, maison, école</li>
                        </ul>
                    </div>
                    <div class="session-image">
                        <img src="https://images.unsplash.com/photo-1513542789411-b6a5d4f31634?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60" alt="Session 1 français">
                    </div>
                </div>
            </div>
            
            <div class="session">
                <h3>Session 2: Niveau Intermédiaire (B1-B2)</h3>
                <div class="session-content">
                    <div class="session-text">
                        <p>Approfondissez votre connaissance du français.</p>
                        <ul class="lesson-list">
                            <li>Les temps verbaux : présent, imparfait, passé composé, futur</li>
                            <li>Les pronoms personnels, relatifs, possessifs</li>
                            <li>Les prépositions de lieu et de temps</li>
                            <li>Les connecteurs logiques</li>
                            <li>Expression orale et écrite</li>
                        </ul>
                    </div>
                    <div class="session-image">
                        <img src="https://images.unsplash.com/photo-1549924231-f129b911e442?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60" alt="Session 2 français">
                    </div>
                </div>
            </div>
            
            <div class="session">
                <h3>Session 3: Niveau Avancé (C1-C2)</h3>
                <div class="session-content">
                    <div class="session-text">
                        <p>Perfectionnez votre maîtrise du français.</p>
                        <ul class="lesson-list">
                            <li>Nuances et registres de langue</li>
                            <li>Orthographe et grammaire avancées</li>
                            <li>Analyse de texte et littérature</li>
                            <li>Expression écrite avancée</li>
                            <li>Culture et civilisation française</li>
                        </ul>
                    </div>
                    <div class="session-image">
                        <img src="https://images.unsplash.com/photo-1493976040374-85c8e12f0c0e?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60" alt="Session 3 français">
                    </div>
                </div>
            </div>
        </section>
    </main>

    <script>
        const buttons = document.querySelectorAll('nav button');
        const sections = document.querySelectorAll('main section');

        buttons.forEach(btn => {
            btn.addEventListener('click', () => {
                // Active le bouton sélectionné
                buttons.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');

                // Affiche la section correspondante
                const lang = btn.getAttribute('data-lang');
                sections.forEach(section => {
                    section.classList.toggle('active', section.id === lang);
                });
            });
        });
    </script>

</body>
</html>