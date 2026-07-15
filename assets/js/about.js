        // Initialize AOS
        AOS.init({
            duration: 800,
            once: true
        });

        // Mentor Data
        const mentorsData = {
            mentor1: {
                name: "BERCHANE Laila",
                role: "Co-Founder & Strategic Partnerships Manager",
                icon: "fas fa-user-tie",
                photo: "../photos/mentors/leilaberchane.jpg",
                gradient: "linear-gradient(135deg, #9237d4, #a3d044)",
                bio: "Co-founder of Team Matrix #11098, Laila leads our strategic partnerships and business development initiatives. Her visionary leadership helps secure crucial sponsorships and collaborations.",
                specialties: ["Strategic Planning", "Partnership Development", "Business Development", "Leadership", "Networking"],
                quote: "Great teams are built on strong partnerships and shared vision. Together, we achieve the impossible."
            },
            mentor2: {
                name: "BERCHANE Imane",
                role: "Co-Founder & Co-CEO",
                icon: "fas fa-crown",
                photo: "../photos/mentors/berchane imane.png",
                gradient: "linear-gradient(135deg, #00cc6a, #a3d044)",
                bio: "Co-founder and Co-CEO of Team Matrix #11098. Imane provides strategic direction and ensures the team stays focused on excellence and innovation.",
                specialties: ["Executive Leadership", "Strategic Vision", "Team Management", "Decision Making", "Innovation"],
                quote: "Leadership is about inspiring others to achieve their full potential. We lead by example."
            },
            mentor3: {
                name:"Saad Zabari",
                role :"Technical Mentor",
                icon :"fas fa-cogs",
                photo :"../photos/mentors/saad pic.jpg",
                gradient :"linear-gradient(135deg, #007bff, #0056b3)",
                bio :"Technical Mentor providing expertise in robotics design, programming, and engineering. Saad guides the team through technical challenges and fosters a culture of innovation.",
                specialties :["Robotics Design", "Programming", "Engineering", "Technical Problem Solving"],
                quote :"In robotics, every challenge is an opportunity to learn and innovate. We embrace challenges with creativity and determination."
            },
            mentor4: {
                name: "SATRAOUY Kenza",
                role: "Operations Manager",
                icon: "fas fa-tasks",
                photo: "../photos/mentors/kenza pic.jpg",
                gradient: "linear-gradient(135deg, #ff6b6b, #ff5252)",
                bio: "Operations Manager ensuring smooth coordination of all team activities. Kenza manages timelines, resources, and processes to keep Team Matrix running efficiently.",
                specialties: ["Project Management", "Operations", "Coordination", "Process Optimization", "Team Coordination"],
                quote: "Great operations are the backbone of great teams. Every detail matters."
            },
            mentor5: {
                name: "ZIRARI Youness",
                role: "LAB Manager",
                icon: "fas fa-flask",
                photo: "../photos/mentors/younes zirari.jpg",
                gradient: "linear-gradient(135deg, #ffa500, #ff8c00)",
                bio: "LAB Manager overseeing our workshop and laboratory facilities. Youness ensures all equipment is maintained and available for the team's building and testing activities.",
                specialties: ["Facility Management", "Equipment Maintenance", "Safety", "Laboratory Operations", "Technical Support"],
                quote: "A well-maintained lab is the foundation for innovation and success."
            },
            mentor6: {
                name: "BENHDACH Fatimazahra",
                role: "Event Coordination",
                icon: "fas fa-lightbulb",
                photo: "../photos/mentors/fatim zahra.jpg",
                gradient: "linear-gradient(135deg, #00d4ff, #0099cc)",
                bio: "Solutions Expert providing technical guidance and innovative problem-solving approaches. Fatimazahra helps the team overcome challenges with creative solutions.",
                specialties: ["Problem Solving", "Technical Expertise", "Innovation", "Troubleshooting", "Analysis"],
                quote: "Every problem has a solution. We just need to think creatively and work together."
            },
            
            mentor7: {
                name: "BOUALLAM Yasser",
                role: "Marketing Coordinator",
                icon: "fas fa-megaphone",
                photo: "../photos/mentors/yasser pic.jpg",
                gradient: "linear-gradient(135deg, #e91e63, #c2185b)",
                bio: "Marketing Coordinator promoting Team Matrix and raising awareness about our mission. Yasser handles communications, social media, and brand strategy.",
                specialties: ["Marketing", "Social Media", "Communications", "Brand Strategy", "Outreach"],
                quote: "Great marketing tells our story and inspires others to believe in our mission."
            },
            mentor8: {
                name: "AKKAD Elmahdi",
                role: "Mechanical Coordinator",
                icon: "fas fa-users",
                photo: "../photos/mentors/MEHDI PIC.jpg",
                gradient: "linear-gradient(135deg, #ff9800, #f57c00)",
                bio: "Facilitator fostering collaboration and communication within Team Matrix. Elmahdi helps create an inclusive environment where every voice is heard.",
                specialties: ["Team Building", "Communication", "Collaboration", "Facilitation", "Conflict Resolution"],
                quote: "Great teams communicate openly and support each other."
            },
            mentor9: {
                name: "ZAISSI Yahya",
                role: "Business & Outreach Coordinator",
                icon: "fas fa-handshake",
                photo: "../photos/mentors/yahya pic.jpg",
                gradient: "linear-gradient(135deg, #2196f3, #1976d2)",
                bio: "Facilitator promoting engagement and cooperation among team members. Yahya ensures everyone feels valued and can contribute their best.",
                specialties: ["Team Engagement", "Cooperation", "Communication", "Facilitation", "Mentoring"],
                quote: "When everyone is engaged, amazing things happen."
            },
            mentor10: {
                name: "DR. Rajaa CHERKAOUI",
                role: "Business",
                icon: "fas fa-handshake",
                photo: "../photos/mentors/DR. Rajaa CHERKAOUI.jpeg",
                gradient: "linear-gradient(135deg, #2196f3, #1976d2)",
                bio: " Ms. Rajaa Charkaoui is involved in the creation of the first Master's program in Medical Physics at the Faculty of Sciences, Mohammed V-Agdal. She is also a member of the Scientific Council of the National Center for Nuclear Energy, Science and Technology Studies (CNESTEN)",
                specialties: ["Team Engagement", "Cooperation", "Communication", "Facilitation", "Mentoring"],
                quote: "When everyone is engaged, amazing things happen."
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
                bio: "Malak Bendaoud is a first-year business management student at OFPPT, passionate about innovation, technology, and entrepreneurship. She has been involved in the FIRST program for 6 years (as a participant, volunteer, and coach), where she has gained experience in robotics competitions.",
                specialties: ["Teamwork", "Project Management", "Social Media Management", "Coaching"],
                quote: "When everyone is engaged, amazing things happen."
            },
             mentor13: {
                name: "HAJAR ZAISSI",
                role: "Business & STEM Student",
                icon: "fas fa-handshake",
                photo: "../photos/mentors/hajr.jpeg",
                gradient: "linear-gradient(135deg, #2196f3, #1976d2)",
                bio: "Hajar is a first-year student at ENCG Settat, passionate about innovation, technology, and entrepreneurship. She has been involved in FIRST programs for several years, where she has gained experience in robotics competitions.",
                specialties: ["Teamwork", "Leadership", "Project Management", "Digital Marketing", "Business Analysis","Event Organization"],
                quote: "Innovation happens when curious minds in business meet the creativity of technology."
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