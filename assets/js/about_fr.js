        // Initialize AOS
        AOS.init({
            duration: 800,
            once: true
        });

        // Mentor Data
        const mentorsData = {
            mentor1: {
                name: "BERCHANE Laila",
                role: "Co-fondatrice et responsable des partenariats stratégiques",
                icon: "fas fa-user-tie",
                photo: "../photos/mentors/leilaberchane.jpg",
                gradient: "linear-gradient(135deg, #9237d4, #a3d044)",
                bio: "Co-fondatrice de l’équipe Matrix #11098, Laila dirige nos partenariats stratégiques et nos initiatives de développement commercial. Son leadership visionnaire aide à obtenir des sponsors et des collaborations essentiels.",
                specialties: ["Planification stratégique", "Développement de partenariats", "Développement commercial", "Leadership", "Réseautage"],
                quote: "Les grandes équipes se construisent grâce à des partenariats solides et une vision partagée. Ensemble, nous réalisons l’impossible."
            },
            mentor2: {
                name: "BERCHANE Imane",
                role: "Co-fondatrice et co-PDG",
                icon: "fas fa-crown",
                photo: "../photos/mentors/berchane imane.png",
                gradient: "linear-gradient(135deg, #00cc6a, #a3d044)",
                bio: "Co-fondatrice et co-PDG de l’équipe Matrix #11098. Imane fournit une direction stratégique et veille à ce que l’équipe reste concentrée sur l’excellence et l’innovation.",
                specialties: ["Leadership exécutif", "Vision stratégique", "Gestion d’équipe", "Prise de décision", "Innovation"],
                quote: "Le leadership consiste à inspirer les autres à atteindre leur plein potentiel. Nous montrons l’exemple."
            },
            mentor3: {
                name:"Saad Zabari",
                role :"Technical Mentor",
                icon :"fas fa-cogs",
                photo :"../photos/mentors/saad pic.jpg",
                gradient :"linear-gradient(135deg, #007bff, #0056b3)",
                bio :"Mentor technique apportant son expertise en conception robotique, programmation et ingénierie. Saad guide l’équipe à travers les défis techniques et favorise une culture d’innovation.",
                specialties :["Conception robotique", "Programmation", "Ingénierie", "Résolution de problèmes techniques"],
                quote :"En robotique, chaque défi est une opportunité d’apprendre et d’innover. Nous relevons les défis avec créativité et détermination."
            },
            mentor4: {
                name: "SATRAOUY Kenza",
                role: "Operations Manager",
                icon: "fas fa-tasks",
                photo: "../photos/mentors/kenza pic.jpg",
                gradient: "linear-gradient(135deg, #ff6b6b, #ff5252)",
                bio: "Responsable des opérations assurant la bonne coordination de toutes les activités de l’équipe. Kenza gère les délais, les ressources et les processus pour que l’équipe Matrix fonctionne efficacement.",
                specialties: ["Gestion de projet", "Opérations", "Coordination", "Optimisation des processus", "Coordination d’équipe"],
                quote: "Une excellente organisation est la base des grandes équipes. Chaque détail compte."
            },
            mentor5: {
                name: "ZIRARI Youness",
                role: "LAB Manager",
                icon: "fas fa-flask",
                photo: "../photos/mentors/younes zirari.jpg",
                gradient: "linear-gradient(135deg, #ffa500, #ff8c00)",
                bio: "Responsable du laboratoire supervisant notre atelier et nos installations de laboratoire. Youness veille à ce que tout le matériel soit entretenu et disponible pour les activités de construction et de test de l’équipe",
                specialties: ["Gestion des installations", "Maintenance des équipements", "Sécurité", "Opérations de laboratoire", "Support technique"],
                quote: "Un laboratoire bien entretenu est la base de l’innovation et du succès."
            },
            mentor6: {
                name: "BENHDACH Fatimazahra",
                role: "Coordination des événements",
                icon: "fas fa-lightbulb",
                photo: "../photos/mentors/fatim zahra.jpg",
                gradient: "linear-gradient(135deg, #00d4ff, #0099cc)",
                bio: "Experte en solutions fournissant des conseils techniques et des approches innovantes de résolution de problèmes. Fatimazahra aide l’équipe à surmonter les défis grâce à des solutions créatives.",
                specialties: ["Résolution de problèmes", "Expertise technique", "Innovation", "Dépannage", "Analyse"],
                quote: "Chaque problème a une solution. Nous devons simplement penser de manière créative et travailler ensemble."
            },
            
            mentor7: {
                name: "BOUALLAM Yasser",
                role: "Marketing Coordinator",
                icon: "fas fa-megaphone",
                photo: "../photos/mentors/yasser pic.jpg",
                gradient: "linear-gradient(135deg, #e91e63, #c2185b)",
                bio: "Coordinateur marketing promouvant l’équipe Matrix et sensibilisant à notre mission. Yasser gère la communication, les réseaux sociaux et la stratégie de marque.",
                specialties: ["Marketing", "Réseaux sociaux", "Communication", "Stratégie de marque", "Sensibilisation"],
                quote: "Un excellent marketing raconte notre histoire et inspire les autres à croire en notre mission."
            },
            mentor8: {
                name: "AKKAD Elmahdi",
                role: "Coordinateur mécanique",
                icon: "fas fa-users",
                photo: "../photos/mentors/MEHDI PIC.jpg",
                gradient: "linear-gradient(135deg, #ff9800, #f57c00)",
                bio: "Facilitateur favorisant la collaboration et la communication au sein de l’équipe Matrix. Elmahdi contribue à créer un environnement inclusif où chaque voix est entendue.",
                specialties: ["Renforcement d’équipe", "Communication", "Collaboration", "Facilitation", "Résolution de conflits"],
                quote: "Les grandes équipes communiquent ouvertement et se soutiennent mutuellement."
            },
            mentor9: {
                name: "ZAISSI Yahya",
                role: "Business & Outreach Coordinator",
                icon: "fas fa-handshake",
                photo: "../photos/mentors/yahya pic.jpg",
                gradient: "linear-gradient(135deg, #2196f3, #1976d2)",
                bio: "Facilitateur promouvant l’engagement et la coopération entre les membres de l’équipe. Yahya veille à ce que chacun se sente valorisé et puisse donner le meilleur de lui-même.",
                specialties: ["Engagement de l’équipe", "Coopération", "Communication", "Facilitation", "Mentorat"],
                quote: "Lorsque tout le monde est engagé, des choses extraordinaires se produisent."
            },
            mentor10: {
                name: "DR. Rajaa CHERKAOUI",
                role: "Business",
                icon: "fas fa-handshake",
                photo: "../photos/mentors/DR. Rajaa CHERKAOUI.jpeg",
                gradient: "linear-gradient(135deg, #2196f3, #1976d2)",
                bio: "Mm Rajaa Charkaoui s'implique également dans la création du premier master de physique médical à la Faculté des sciences Mohammed V-Agdal.Elle est également membre du conseil scientifique du Centre national des études des sciences et techniques nucléaires (CNESTEN).",
                specialties: ["Team Engagement", "Cooperation", "Communication", "Facilitation", "Mentoring"],
                quote: "Lorsque tout le monde est impliqué, des choses extraordinaires se produisent."
            },
             mentor11: {
                name: "Fatima-Zahra Abouki",
                role: "Sponsors",
                icon: "fas fa-star me-1",
                photo: "../photos/mentors/Fatima-Zahra Aboukir.jpeg",
                gradient: "linear-gradient(135deg, #2196f3, #1976d2)",
                bio: "Facilitator promoting engagement and cooperation among team members. Yahya ensures everyone feels valued and can contribute their best.",
                specialties: ["Team Engagement", "Cooperation", "Communication", "Facilitation", "Mentoring"],
                quote: "When everyone is engaged, amazing things happen."
            }, 
            mentor12: {
                name: "Malak Bendaoud",
                role: "Business",
                icon: "fas fa-handshake",
                photo: "../photos/mentors/malak.jpeg",
                gradient: "linear-gradient(135deg, #2196f3, #1976d2)",
                bio: "Malak Bendaoud est une étudiante en première année en gestion des entreprises à l’OFPPT, passionnée par l’innovation, la technologie et l’entrepreneuriat. Elle est impliquée dans le programme FIRST depuis 6 ans (en tant que participante, bénévole et coach), où elle a acquis de l’expérience dans les compétitions de robotique.",
                specialties: ["Travail d’équipe", "gestion de projet", "gestion des réseaux sociaux", "encadrement (coaching)"],
                quote: "Créer des souvenirs plutôt que seulement construire des robots."
            },
            mentor13: {
                name: "HAJAR ZAISSI",
                role: "Business & STEM Student",
                icon: "fas fa-handshake",
                photo: "../photos/mentors/hajr.jpeg",
                gradient: "linear-gradient(135deg, #2196f3, #1976d2)",
                bio: "Hajar est une Étudiante en première année à l’ENCG Settat, passionnée par l’innovation, la technologie et l’entrepreneuriat,est engagée dans les programmes FIRST depuis plusieurs années, où elle a acquis de l’expérience dans les compétitions de robotique",
                specialties: ["Travail d’équipe", "Leadership", "Gestion de projet", "Marketing digital", "Analyse commerciale","Organisation d’événements"],
                quote: "Innovation se produit lorsque des esprits curieux du monde des affaires rencontrent la créativité de la technologie."
            },           
        };

        function openMentorModal(mentorId) {
            const mentor = mentorsData[mentorId];
            const modal = document.getElementById('mentorModal');
            
            document.getElementById('modalName').textContent = mentor.name;
            document.getElementById('modalRole').innerHTML = `<i class="${mentor.icon} me-2"></i>${mentor.role}`;
            document.getElementById('modalBio').textContent = mentor.bio;
            document.getElementById('modalQuote').textContent = mentor.quote;
            
            const avatar = document.getElementById('modalAvatar');
            avatar.style.backgroundImage = `url('${mentor.photo}')`;
            avatar.style.backgroundSize = 'cover';
            avatar.style.backgroundPosition = 'center';
            avatar.innerHTML = '';
            
            const specialtiesContainer = document.getElementById('modalSpecialties');
            specialtiesContainer.innerHTML = mentor.specialties.map(spec => 
                `<span class="specialty-tag">${spec}</span>`
            ).join('');
            
            modal.classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        function closeMentorModal() {
            document.getElementById('mentorModal').classList.remove('active');
            document.body.style.overflow = 'auto';
        }

        // Close on ESC key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') closeMentorModal();
        });

        // Mobile menu
        const hamburgerBtn = document.getElementById('hamburgerBtn');
        const mobileMenu = document.getElementById('mobileMenu');
        
        if (hamburgerBtn && mobileMenu) {
            hamburgerBtn.addEventListener('click', function() {
                mobileMenu.classList.toggle('active');
            });
        }

        // Back to top
        const backToTopBtn = document.getElementById('backToTop');
        
        window.addEventListener('scroll', function() {
            if (window.pageYOffset > 300) {
                backToTopBtn.style.display = 'block';
            } else {
                backToTopBtn.style.display = 'none';
            }
        });

        backToTopBtn.addEventListener('click', function() {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });