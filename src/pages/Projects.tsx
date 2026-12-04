import { motion } from "framer-motion";
import Header from "@/components/Header";
import Footer from "@/components/Footer";
import PageHeader from "@/components/PageHeader";
import ProjectCard from "@/components/ProjectCard";
import CTASection from "@/components/CTASection";
import { useContent } from "@/context/ContentContext";
import SEOHead from "@/components/SEOHead";

const fallbackProjects = [
  {
    image: "/street_drama_05.jpg",
    tag: "விழிப்புணர்வு (Awareness)",
    title: "போதைப்பொருள் ஒழிப்பு விழிப்புணர்வு வீதி நாடகம்",
    description: "மாணவர்களிடையே போதைப்பொருள் பாவனையின் தீமைகள் மற்றும் சமூகப் பொறுப்பு தொடர்பான நாடளாவிய வீதி நாடக விழிப்புணர்வு.",
    link: "/blog/1",
    isNew: true,
  },
  {
    image: "/seminar_physics_pariyovan.jpg",
    tag: "கல்வி (Education)",
    title: "உயர் தர மாணவர்களுக்கான Physics கருத்தரங்கு",
    description: "உயர் தர மாணவர்களின் பரீட்சை வெற்றிக்கான விசேட இலவச இயற்பியல் பாடக் கருத்தரங்கு வழிகாட்டல் தொடர்.",
    link: "/blog/13",
    isNew: true,
  },
  {
    image: "/seminar_maths_hayes.jpg",
    tag: "கல்வி (Education)",
    title: "சாதாரண தர இலவச கணிதப் பாடக் கருத்தரங்கு",
    description: "க.பொ.த சாதாரண தர மாணவர்களுக்கான இலவச விசேட கணிதப் பாடப் பயிற்சிகளும் வழிகாட்டல் செயலமர்வுகளும்.",
    link: "/blog/7",
    isNew: true,
  },
  {
    image: "/street_drama_04.jpg",
    tag: "சமூகம் (Community)",
    title: "இளைஞர் நல்வாழ்வு & கலை ஆற்றுகைகள்",
    description: "சிவாலயா ஆற்றுகைக் குழுவினருடன் இணைந்து மாணவர்களிடையே விழிப்புணர்வை ஏற்படுத்தும் கலை நயமிக்க வீதி நாடகங்கள்.",
    link: "/blog/2",
  },
  {
    image: "/seminar_maths_almackiya.jpg",
    tag: "கல்வி (Education)",
    title: "பாடசாலை மட்ட இலவசப் பயிற்சிக் கருத்தரங்குகள்",
    description: "பிரதேச மட்டத்தில் பின்தங்கிய பாடசாலை மாணவர்களுக்கு சமமான கற்றல் வாய்ப்புகளை வழங்கும் இலவசக் கருத்தரங்குகள்.",
    link: "/blog/8",
  },
  {
    image: "/street_drama_03.jpg",
    tag: "விழிப்புணர்வு (Awareness)",
    title: "சமூகப் பாதுகாப்பு & போதைப்பொருள் ஒழிப்பு",
    description: "இளைய தலைமுறையினரை நல்வழிப்படுத்தும் முகமாக ஒழுங்கமைக்கப்படும் தொடர்ச்சியான பாடசாலை விழிப்புணர்வுத் திட்டங்கள்.",
    link: "/blog/3",
  },
];

const fallbackImpactStats = [
  { value: "25+", label: "Active Projects" },
  { value: "50+", label: "Villages Reached" },
  { value: "5000+", label: "Lives Changed" },
  { value: "₹2M+", label: "Funds Raised" },
];

const Projects = () => {
  const { programs: dynamicPrograms, stats: dynamicStats } = useContent();

  const projects = (dynamicPrograms && dynamicPrograms.length > 0)
    ? dynamicPrograms.map((p, idx) => ({
        image: p.image || "/hero_bg_3.jpg",
        tag: p.tag || "General",
        title: p.title,
        description: p.description,
        link: fallbackProjects[idx % fallbackProjects.length]?.link || `/blog`,
        isNew: idx < 3
      }))
    : fallbackProjects;

  const impactStats = (dynamicStats && dynamicStats.length > 0)
    ? dynamicStats.map(s => ({
        value: `${s.prefix || ""}${s.value}${s.suffix || "+"}`,
        label: s.label_en
      }))
    : fallbackImpactStats;

  const projectsSchema = [
    {
      "@context": "https://schema.org",
      "@type": "CollectionPage",
      "@id": "https://akneeswaram.org/projects#webpage",
      url: "https://akneeswaram.org/projects",
      name: "Our Projects & Initiatives | Akneeswaram Foundation",
      description: "Community initiatives, free educational revision seminars, and youth street drama campaigns conducted across Sri Lanka by Akneeswaram Foundation.",
      isPartOf: { "@id": "https://akneeswaram.org/#website" }
    },
    {
      "@context": "https://schema.org",
      "@type": "BreadcrumbList",
      itemListElement: [
        { "@type": "ListItem", position: 1, name: "Home", item: "https://akneeswaram.org/" },
        { "@type": "ListItem", position: 2, name: "Our Projects", item: "https://akneeswaram.org/projects" }
      ]
    }
  ];

  return (
    <main className="min-h-screen pb-16 lg:pb-0">
      <SEOHead
        title="Our Projects, Educational Seminars & Community Work"
        description="Discover grassroots projects by Akneeswaram Foundation (அக்னீஸ்வரம் அறக்கட்டளை) — free O/L and A/L student revision seminars, youth anti-narcotics street dramas, and social welfare across Sri Lanka."
        keywords="Akneeswaram Foundation projects, Sri Lanka educational charity, free maths seminars, narcotics prevention drama, student revision Sri Lanka, Tamil community projects"
        schema={projectsSchema}
      />
      <Header />

      <PageHeader
        title="Our Projects | எமது திட்டங்கள்"
        subtitle="Empowering students and transforming communities through sustainable initiatives"
        backgroundImage="/hero_bg_3.jpg"
      />

      {/* Projects Grid - Mobile optimized */}
      <section className="py-10 sm:py-14 lg:py-20">
        <div className="container mx-auto px-5 sm:px-6">
          <div className="text-center mb-8 sm:mb-10 lg:mb-12">
            <motion.span 
              className="inline-block px-3 py-1 sm:px-4 sm:py-1.5 rounded-full bg-primary/10 text-primary text-[10px] sm:text-xs lg:text-sm font-semibold uppercase tracking-wider mb-3"
              initial={{ opacity: 0, y: 20 }}
              whileInView={{ opacity: 1, y: 0 }}
              viewport={{ once: true }}
            >
              Making Impact
            </motion.span>
            <motion.h2 
              className="text-2xl sm:text-3xl lg:text-4xl font-bold text-foreground font-display"
              initial={{ opacity: 0, y: 20 }}
              whileInView={{ opacity: 1, y: 0 }}
              viewport={{ once: true }}
              transition={{ delay: 0.1 }}
            >
              Active Campaigns
            </motion.h2>
            <motion.p 
              className="text-muted-foreground text-sm sm:text-base lg:text-lg max-w-2xl mx-auto mt-2 sm:mt-3"
              initial={{ opacity: 0, y: 20 }}
              whileInView={{ opacity: 1, y: 0 }}
              viewport={{ once: true }}
              transition={{ delay: 0.2 }}
            >
              Discover the initiatives transforming communities across Sri Lanka.
            </motion.p>
          </div>

          <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 sm:gap-6 lg:gap-8">
            {projects.map((project, index) => (
              <ProjectCard
                key={project.title}
                image={project.image}
                tag={project.tag}
                title={project.title}
                description={project.description}
                link={project.link}
                buttonText="Read Details"
                isNew={project.isNew}
                delay={index * 100}
              />
            ))}
          </div>
        </div>
      </section>

      {/* Impact Stats - Mobile optimized */}
      <section className="py-10 sm:py-14 lg:py-20 bg-muted">
        <div className="container mx-auto px-5 sm:px-6 text-center">
          <motion.h2 
            className="text-2xl sm:text-3xl lg:text-4xl font-bold text-foreground mb-6 sm:mb-8 lg:mb-12 font-display"
            initial={{ opacity: 0, y: 20 }}
            whileInView={{ opacity: 1, y: 0 }}
            viewport={{ once: true }}
          >
            Project Impact
          </motion.h2>
          <div className="grid grid-cols-2 md:grid-cols-4 gap-3 sm:gap-4 lg:gap-6">
            {impactStats.map((stat, index) => (
              <motion.div 
                key={stat.label}
                className="bg-card rounded-xl sm:rounded-2xl lg:rounded-3xl p-4 sm:p-6 lg:p-8 shadow-soft border border-border/50"
                initial={{ opacity: 0, scale: 0.9 }}
                whileInView={{ opacity: 1, scale: 1 }}
                viewport={{ once: true }}
                transition={{ delay: index * 0.1 }}
              >
                <div className="text-xl sm:text-2xl md:text-3xl lg:text-4xl font-extrabold bg-gradient-to-r from-primary to-primary/70 bg-clip-text text-transparent">
                  {stat.value}
                </div>
                <p className="text-muted-foreground mt-1 sm:mt-2 text-[10px] sm:text-xs lg:text-base">{stat.label}</p>
              </motion.div>
            ))}
          </div>
        </div>
      </section>

      <CTASection />
      <Footer />
    </main>
  );
};

export default Projects;
