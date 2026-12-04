import { motion } from "framer-motion";
import { User } from "lucide-react";
import Header from "@/components/Header";
import Footer from "@/components/Footer";
import PageHeader from "@/components/PageHeader";
import CTASection from "@/components/CTASection";
import { useContent } from "@/context/ContentContext";
import SEOHead from "@/components/SEOHead";
import { CheckCircle2 } from "lucide-react";

interface TeamMember {
  name: string;
  role: string;
  image?: string;
  initials?: string;
  bio?: string;
}

const defaultTeamMembers: TeamMember[] = [
  {
    name: "சுதானந்த சுவாமிகள்",
    role: "நிறுவனர் & தலைவர் (Founder & President)",
    image: "/founder_new.jpg",
    bio: "அக்னீஸ்வரம் அறக்கட்டளையின் வழிகாட்டலும் நிறுவனருமாக இருந்து சமூக விழிப்புணர்வு மற்றும் கல்வி மறுமலர்ச்சிப் பணிகளை வழிநடத்தி வருகின்றார்.",
  },
  {
    name: "Y. Santharuban",
    role: "பணிப்பாளர் (Director)",
    initials: "YS",
    bio: "அக்னீஸ்வரம் அறக்கட்டளையின் செயற்பாடுகள், சமூக விழிப்புணர்வு மற்றும் திட்ட ஒருங்கிணைப்புப் பணிகளை வழிநடத்தி வருகின்றார்.",
  },
];

const About = () => {
  const { team: dynamicTeam, settings } = useContent();

  const teamMembers: TeamMember[] = (dynamicTeam && dynamicTeam.length > 0)
    ? dynamicTeam.map(t => ({
        name: t.name,
        role: t.role_ta ? `${t.role_ta} (${t.role_en})` : t.role_en,
        image: t.image,
        initials: t.initials,
        bio: t.bio_ta || t.bio_en
      }))
    : defaultTeamMembers;

  const aboutSchema = [
    {
      "@context": "https://schema.org",
      "@type": "AboutPage",
      "@id": "https://akneeswaram.org/about#webpage",
      url: "https://akneeswaram.org/about",
      name: "About Akneeswaram Foundation",
      description: "History, vision, mission, and leadership of Akneeswaram Foundation, founded in 2015 by சுதானந்த சுவாமிகள்.",
      isPartOf: { "@id": "https://akneeswaram.org/#website" }
    },
    {
      "@context": "https://schema.org",
      "@type": "BreadcrumbList",
      itemListElement: [
        { "@type": "ListItem", position: 1, name: "Home", item: "https://akneeswaram.org/" },
        { "@type": "ListItem", position: 2, name: "About Us", item: "https://akneeswaram.org/about" }
      ]
    },
    {
      "@context": "https://schema.org",
      "@type": "Person",
      name: "சுதானந்த சுவாமிகள்",
      jobTitle: "Founder & President",
      worksFor: { "@id": "https://akneeswaram.org/#organization" },
      image: "https://akneeswaram.org/founder_new.jpg"
    },
    {
      "@context": "https://schema.org",
      "@type": "Person",
      name: "Y. Santharuban",
      jobTitle: "Director",
      worksFor: { "@id": "https://akneeswaram.org/#organization" }
    }
  ];

  return (
    <main className="min-h-screen pb-16 lg:pb-0">
      <SEOHead
        title="About Our Foundation, Mission & Leadership"
        description="Learn about Akneeswaram Foundation (அக்னீஸ்வரம் அறக்கட்டளை), founded in 2015 by சுதானந்த சுவாமிகள், dedicated to transforming communities across Sri Lanka through education, youth guidance, and social empowerment."
        keywords="About Akneeswaram Foundation, Akneeswaram history, சுதானந்த சுவாமிகள், Sudhanandha Swamigal, Y Santharuban, Sri Lanka charity leadership, nonprofit mission Sri Lanka, Tamil foundation Sri Lanka"
        schema={aboutSchema}
      />
      <Header />

      <PageHeader
        title="Who We Are | எமது அறிமுகம்"
        subtitle="Dedicated to transforming communities across Sri Lanka since 2015"
        backgroundImage="/about_bg.jpg"
      />

      {/* Story Section */}
      <section className="py-10 sm:py-14 lg:py-20">
        <div className="container mx-auto px-5 sm:px-6">
          <div className="grid lg:grid-cols-2 gap-8 sm:gap-10 lg:gap-16 items-center">
            <motion.div
              initial={{ opacity: 0, x: -40 }}
              whileInView={{ opacity: 1, x: 0 }}
              viewport={{ once: true }}
              transition={{ duration: 0.6 }}
            >
              <span className="inline-block px-3 py-1 sm:px-4 sm:py-1.5 rounded-full bg-accent/15 text-accent-foreground text-[10px] sm:text-xs lg:text-sm font-semibold uppercase tracking-widest mb-4 sm:mb-5">
                Our Story | எமது வரலாறு
              </span>
              <h2 className="text-xl sm:text-2xl lg:text-4xl font-bold text-foreground mb-4 sm:mb-6 font-display leading-tight">
                A Decade of Dedication & Service
              </h2>
              <div className="space-y-4 sm:space-y-5 text-muted-foreground text-sm sm:text-base lg:text-lg leading-relaxed">
                <p>
                  Founded in 2015 under the spiritual guidance of <strong>சுதானந்த சுவாமிகள் (Sudhanandha Swamigal)</strong>, Akneeshwaram began as a passionate movement dedicated to uplifting rural, estate, and underprivileged communities in Sri Lanka.
                </p>
                <p>
                  Our name, rooted in ancient cultural heritage, represents our core belief: that genuine and lasting prosperity comes from self-reliance, moral guidance, and educational empowerment. We do not simply distribute one-time aid — we build academic capacity, foster independent thinking, and keep our youth protected from social hazards.
                </p>
              </div>
            </motion.div>
            <motion.div
              initial={{ opacity: 0, x: 40 }}
              whileInView={{ opacity: 1, x: 0 }}
              viewport={{ once: true }}
              transition={{ duration: 0.6, delay: 0.2 }}
              className="relative"
            >
              <img
                src="/activity_4.jpg"
                alt="Our team at work"
                className="rounded-xl sm:rounded-2xl lg:rounded-3xl shadow-elevated w-full aspect-[4/3] object-cover"
                loading="lazy"
              />
              <div className="hidden sm:block absolute -bottom-6 -left-6 w-24 sm:w-32 h-24 sm:h-32 bg-primary/10 rounded-xl sm:rounded-3xl -z-10" />
            </motion.div>
          </div>
        </div>
      </section>

      {/* Vision, Mission & Objectives Section */}
      <section className="py-12 sm:py-16 bg-muted/40 border-y border-border/40">
        <div className="container mx-auto px-5 sm:px-6">
          <div className="max-w-4xl mx-auto space-y-12">
            <div className="grid md:grid-cols-2 gap-8">
              <div className="bg-card p-6 sm:p-8 rounded-2xl sm:rounded-3xl border border-border/50 shadow-sm">
                <span className="text-xs font-bold text-primary uppercase tracking-widest">Our Vision | எமது தூரநோக்கு</span>
                <h3 className="text-xl sm:text-2xl font-bold font-display text-foreground mt-2 mb-3">
                  A Resilient, Educated & Self-Reliant Society
                </h3>
                <p className="text-muted-foreground text-sm sm:text-base leading-relaxed">
                  To nurture a future where every student receives equitable educational guidance, every youth is safeguarded from harmful substances, and every community thrives through unity, cultural integrity, and self-sufficiency.
                </p>
              </div>

              <div className="bg-card p-6 sm:p-8 rounded-2xl sm:rounded-3xl border border-border/50 shadow-sm">
                <span className="text-xs font-bold text-accent-foreground uppercase tracking-widest">Our Mission | எமது பணி</span>
                <h3 className="text-xl sm:text-2xl font-bold font-display text-foreground mt-2 mb-3">
                  Empowering Through Knowledge & Action
                </h3>
                <p className="text-muted-foreground text-sm sm:text-base leading-relaxed">
                  Conducting targeted, completely free educational revision seminars for exam candidates, delivering grassroots street drama awareness against narcotics, and providing compassionate community welfare across Sri Lanka.
                </p>
              </div>
            </div>

            {/* Core Objectives */}
            <div>
              <div className="text-center mb-8">
                <span className="text-xs font-bold text-primary uppercase tracking-widest">Core Objectives | முக்கிய நோக்கங்கள்</span>
                <h3 className="text-xl sm:text-3xl font-bold font-display text-foreground mt-2">
                  Four Pillars of Our Community Initiatives
                </h3>
              </div>
              <div className="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div className="bg-card p-5 rounded-2xl border border-border/50">
                  <div className="w-10 h-10 rounded-xl bg-primary/10 text-primary flex items-center justify-center font-bold mb-3">01</div>
                  <h4 className="font-bold text-sm text-foreground">Free Education & Seminars</h4>
                  <p className="text-xs text-muted-foreground mt-1.5 leading-relaxed">
                    Providing intensive O/L Mathematics and A/L Physics seminars with model papers across estate and rural schools.
                  </p>
                </div>
                <div className="bg-card p-5 rounded-2xl border border-border/50">
                  <div className="w-10 h-10 rounded-xl bg-primary/10 text-primary flex items-center justify-center font-bold mb-3">02</div>
                  <h4 className="font-bold text-sm text-foreground">Narcotics Prevention Dramas</h4>
                  <p className="text-xs text-muted-foreground mt-1.5 leading-relaxed">
                    Staging nationwide street drama performances with Sivalaya troupe to steer students and youth away from drugs.
                  </p>
                </div>
                <div className="bg-card p-5 rounded-2xl border border-border/50">
                  <div className="w-10 h-10 rounded-xl bg-primary/10 text-primary flex items-center justify-center font-bold mb-3">03</div>
                  <h4 className="font-bold text-sm text-foreground">Community Welfare</h4>
                  <p className="text-xs text-muted-foreground mt-1.5 leading-relaxed">
                    Assisting low-income families with essential school supplies, elder care, and community food distributions.
                  </p>
                </div>
                <div className="bg-card p-5 rounded-2xl border border-border/50">
                  <div className="w-10 h-10 rounded-xl bg-primary/10 text-primary flex items-center justify-center font-bold mb-3">04</div>
                  <h4 className="font-bold text-sm text-foreground">Cultural Heritage & Harmony</h4>
                  <p className="text-xs text-muted-foreground mt-1.5 leading-relaxed">
                    Celebrating traditional festivals and nurturing cultural identity and communal harmony among diverse groups.
                  </p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      {/* Team Section */}
      <section className="py-10 sm:py-14 lg:py-20 bg-muted/30">
        <div className="container mx-auto px-5 sm:px-6">
          <div className="text-center mb-8 sm:mb-10 lg:mb-16">
            <motion.span 
              className="inline-block px-3 py-1 sm:px-4 sm:py-1.5 rounded-full bg-accent/15 text-accent-foreground text-[10px] sm:text-xs lg:text-sm font-semibold uppercase tracking-widest mb-4 sm:mb-5"
              initial={{ opacity: 0, y: 20 }}
              whileInView={{ opacity: 1, y: 0 }}
              viewport={{ once: true }}
            >
              Leadership | தலைமைத்துவம்
            </motion.span>
            <motion.h2 
              className="text-2xl sm:text-3xl lg:text-5xl font-bold text-foreground font-display"
              initial={{ opacity: 0, y: 20 }}
              whileInView={{ opacity: 1, y: 0 }}
              viewport={{ once: true }}
              transition={{ delay: 0.1 }}
            >
              Our Leadership
            </motion.h2>
            <motion.div 
              className="w-16 sm:w-20 h-1 bg-primary mx-auto rounded-full mt-4 sm:mt-6"
              initial={{ scaleX: 0 }}
              whileInView={{ scaleX: 1 }}
              viewport={{ once: true }}
              transition={{ delay: 0.2, duration: 0.6 }}
            />
          </div>
          
          {/* Leadership Cards Grid - Responsive 2 columns */}
          <div className="grid grid-cols-1 md:grid-cols-2 gap-6 sm:gap-8 max-w-4xl mx-auto">
            {teamMembers.map((member, index) => (
              <motion.div
                key={member.name}
                className="group w-full"
                initial={{ opacity: 0, y: 30 }}
                whileInView={{ opacity: 1, y: 0 }}
                viewport={{ once: true }}
                transition={{ delay: index * 0.15 }}
              >
                <div className="bg-card rounded-2xl sm:rounded-3xl overflow-hidden shadow-soft border border-border/40 hover:shadow-elevated transition-all duration-500 hover:-translate-y-2 text-center h-full flex flex-col">
                  {member.image ? (
                    <div className="relative overflow-hidden aspect-[4/3] sm:aspect-square">
                      <img
                        src={member.image}
                        alt={member.name}
                        className="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700"
                        loading="lazy"
                      />
                      <div className="absolute inset-0 bg-gradient-to-t from-black/50 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300" />
                    </div>
                  ) : (
                    <div className="relative overflow-hidden aspect-[4/3] sm:aspect-square bg-gradient-to-br from-secondary via-secondary/95 to-slate-900 flex flex-col items-center justify-center p-6 border-b border-border/30">
                      <div className="w-24 h-24 sm:w-28 sm:h-28 rounded-full bg-white/10 border-2 border-accent/50 flex items-center justify-center text-accent text-3xl sm:text-4xl font-bold font-display shadow-xl group-hover:scale-105 transition-transform duration-500">
                        {member.initials || "YS"}
                      </div>
                      <div className="mt-4 flex items-center gap-1.5 px-3.5 py-1 rounded-full bg-white/10 text-white/90 text-xs font-medium backdrop-blur-sm border border-white/15">
                        <User className="w-3.5 h-3.5 text-accent" />
                        <span>Director | பணிப்பாளர்</span>
                      </div>
                    </div>
                  )}
                  <div className="p-5 sm:p-6 lg:p-8 flex-1 flex flex-col justify-between">
                    <div>
                      <h3 className="text-xl sm:text-2xl font-bold text-card-foreground font-display">
                        {member.name}
                      </h3>
                      <p className="text-primary font-semibold text-sm sm:text-base mt-1.5">{member.role}</p>
                    </div>
                    {member.bio && (
                      <p className="text-muted-foreground text-xs sm:text-sm mt-4 leading-relaxed">
                        {member.bio}
                      </p>
                    )}
                  </div>
                </div>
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

export default About;
