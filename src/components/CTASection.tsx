import { Heart, Users, ArrowRight, Sparkles } from "lucide-react";
import { motion, useScroll, useTransform } from "framer-motion";
import { useRef } from "react";
import { FloatingParticles, GlowingDot } from "./animations/FloatingElements";

const CTASection = () => {
  const sectionRef = useRef<HTMLDivElement>(null);
  const { scrollYProgress } = useScroll({
    target: sectionRef,
    offset: ["start end", "end start"],
  });

  const backgroundY = useTransform(scrollYProgress, [0, 1], [0, 100]);
  const opacity = useTransform(scrollYProgress, [0, 0.3, 0.7, 1], [0.5, 1, 1, 0.5]);

  return (
    <section ref={sectionRef} className="relative py-20 sm:py-24 lg:py-32 overflow-hidden">
      {/* Rich Background with parallax */}
      <motion.div 
        className="absolute inset-0 bg-gradient-to-br from-secondary via-secondary to-[hsl(223,100%,12%)]"
        style={{ y: backgroundY }}
      />
      
      {/* Mesh gradient overlay */}
      <div className="absolute inset-0 opacity-30"
           style={{
             background: "radial-gradient(circle at 20% 30%, hsla(349, 85%, 44%, 0.15) 0%, transparent 40%), radial-gradient(circle at 80% 70%, hsla(48, 96%, 50%, 0.15) 0%, transparent 40%)"
           }} />
      
      {/* Animated floating particles */}
      <FloatingParticles count={8} />
      
      {/* Animated decorative elements with glow */}
      <GlowingDot className="absolute top-1/4 left-[10%]" color="accent" size="md" />
      <GlowingDot className="absolute top-1/3 right-[15%]" color="primary" size="lg" />
      <GlowingDot className="absolute bottom-1/4 left-1/4" color="accent" size="sm" />
      <GlowingDot className="absolute bottom-1/3 right-1/3" color="white" size="sm" />
      
      {/* Large glowing orbs */}
      <motion.div 
        className="absolute -top-32 -left-32 w-[500px] h-[500px] rounded-full"
        style={{
          background: "radial-gradient(circle, hsla(349, 85%, 44%, 0.12) 0%, transparent 70%)",
        }}
        animate={{
          scale: [1, 1.1, 1],
          opacity: [0.5, 0.8, 0.5],
        }}
        transition={{ duration: 8, repeat: Infinity, ease: "easeInOut" }}
      />
      <motion.div 
        className="absolute -bottom-32 -right-32 w-[400px] h-[400px] rounded-full"
        style={{
          background: "radial-gradient(circle, hsla(48, 96%, 50%, 0.12) 0%, transparent 70%)",
        }}
        animate={{
          scale: [1, 1.15, 1],
          opacity: [0.4, 0.7, 0.4],
        }}
        transition={{ duration: 10, repeat: Infinity, ease: "easeInOut", delay: 2 }}
      />

      {/* Content */}
      <motion.div 
        className="container mx-auto px-6 relative z-10"
        style={{ opacity }}
      >
        <motion.div 
          className="max-w-3xl mx-auto text-center"
          initial={{ opacity: 0, y: 40 }}
          whileInView={{ opacity: 1, y: 0 }}
          viewport={{ once: true }}
          transition={{ duration: 0.8 }}
        >
          {/* Badge with sparkle and glow */}
          <motion.div 
            className="inline-flex items-center gap-2 px-5 py-2 rounded-full bg-gradient-to-r from-accent/20 to-accent/10 border border-accent/30 text-accent text-xs sm:text-sm font-semibold uppercase tracking-widest mb-6 shadow-gold"
            initial={{ opacity: 0, scale: 0.8 }}
            whileInView={{ opacity: 1, scale: 1 }}
            viewport={{ once: true }}
            transition={{ delay: 0.2, type: "spring" }}
            whileHover={{ scale: 1.05 }}
          >
            <motion.div
              animate={{ rotate: [0, 15, -15, 0] }}
              transition={{ duration: 2, repeat: Infinity }}
            >
              <Sparkles className="w-4 h-4" />
            </motion.div>
            Make a Difference
          </motion.div>
          
          <motion.h2 
            className="font-display text-3xl sm:text-4xl lg:text-5xl font-bold text-primary-foreground mb-6 leading-tight"
            initial={{ opacity: 0, y: 30 }}
            whileInView={{ opacity: 1, y: 0 }}
            viewport={{ once: true }}
            transition={{ delay: 0.3 }}
          >
            Ready to <span className="gradient-text-gold">Change Lives</span>?
          </motion.h2>
          
          <motion.p 
            className="text-primary-foreground/70 text-base sm:text-lg lg:text-xl max-w-2xl mx-auto mb-10 leading-relaxed"
            initial={{ opacity: 0, y: 20 }}
            whileInView={{ opacity: 1, y: 0 }}
            viewport={{ once: true }}
            transition={{ delay: 0.4 }}
          >
            Join our movement to uplift communities. Every contribution, big or small, creates a brighter future for generations to come.
          </motion.p>
          
          <motion.div 
            className="flex flex-col sm:flex-row gap-4 justify-center"
            initial={{ opacity: 0, y: 20 }}
            whileInView={{ opacity: 1, y: 0 }}
            viewport={{ once: true }}
            transition={{ delay: 0.5 }}
          >
            <motion.a 
              href="/contact"
              className="btn-primary text-base px-10 py-4 flex items-center justify-center gap-2.5 group"
              whileHover={{ scale: 1.03, boxShadow: "0 10px 40px -10px rgba(206, 17, 45, 0.6)" }}
              whileTap={{ scale: 0.98 }}
            >
              <Heart className="w-5 h-5" />
              Donate Now
              <ArrowRight className="w-4 h-4 opacity-0 -ml-4 group-hover:opacity-100 group-hover:ml-0 transition-all" />
            </motion.a>
            <motion.a 
              href="/contact"
              className="inline-flex items-center justify-center px-10 py-4 rounded-full font-semibold border-2 border-accent/40 text-accent bg-accent/5 hover:bg-accent/15 hover:border-accent transition-all duration-300 text-base gap-2.5 backdrop-blur-sm"
              whileHover={{ scale: 1.03, boxShadow: "0 0 30px -5px rgba(241, 196, 15, 0.3)" }}
              whileTap={{ scale: 0.98 }}
            >
              <Users className="w-5 h-5" />
              Become a Volunteer
            </motion.a>
          </motion.div>
        </motion.div>
      </motion.div>
      
      {/* Bottom gold accent line with animation */}
      <motion.div 
        className="absolute bottom-0 left-0 right-0 h-1 bg-gradient-to-r from-transparent via-accent/60 to-transparent"
        initial={{ scaleX: 0 }}
        whileInView={{ scaleX: 1 }}
        viewport={{ once: true }}
        transition={{ duration: 1, delay: 0.5 }}
      />
    </section>
  );
};

export default CTASection;
