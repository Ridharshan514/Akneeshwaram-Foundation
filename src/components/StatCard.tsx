import { useEffect, useState, useRef } from "react";
import { motion, useMotionValue, useSpring, useTransform } from "framer-motion";

interface StatCardProps {
  value: number;
  label: string;
  suffix?: string;
  delay?: number;
}

const StatCard = ({ value, label, suffix = "+", delay = 0 }: StatCardProps) => {
  const [displayValue, setDisplayValue] = useState(0);
  const [hasAnimated, setHasAnimated] = useState(false);
  const ref = useRef<HTMLDivElement>(null);

  // 3D tilt effect
  const x = useMotionValue(0);
  const y = useMotionValue(0);
  const rotateX = useSpring(useTransform(y, [-0.5, 0.5], [8, -8]), { damping: 20, stiffness: 300 });
  const rotateY = useSpring(useTransform(x, [-0.5, 0.5], [-8, 8]), { damping: 20, stiffness: 300 });

  const handleMouseMove = (e: React.MouseEvent<HTMLDivElement>) => {
    if (!ref.current) return;
    const rect = ref.current.getBoundingClientRect();
    const xPos = (e.clientX - rect.left) / rect.width - 0.5;
    const yPos = (e.clientY - rect.top) / rect.height - 0.5;
    x.set(xPos);
    y.set(yPos);
  };

  const handleMouseLeave = () => {
    x.set(0);
    y.set(0);
  };

  useEffect(() => {
    const observer = new IntersectionObserver(
      (entries) => {
        if (entries[0].isIntersecting && !hasAnimated) {
          setHasAnimated(true);
          
          setTimeout(() => {
            const duration = 2000;
            const startTime = Date.now();

            const animate = () => {
              const elapsed = Date.now() - startTime;
              const progress = Math.min(elapsed / duration, 1);
              const eased = 1 - Math.pow(1 - progress, 4);
              setDisplayValue(Math.floor(eased * value));

              if (progress < 1) {
                requestAnimationFrame(animate);
              }
            };

            requestAnimationFrame(animate);
          }, delay);
        }
      },
      { threshold: 0.3 }
    );

    if (ref.current) {
      observer.observe(ref.current);
    }

    return () => observer.disconnect();
  }, [value, delay, hasAnimated]);

  return (
    <motion.div 
      ref={ref} 
      className="relative bg-primary-foreground/5 backdrop-blur-md rounded-2xl lg:rounded-3xl p-6 sm:p-8 lg:p-10 text-center border border-primary-foreground/10 overflow-hidden group cursor-default"
      style={{
        rotateX,
        rotateY,
        transformStyle: "preserve-3d",
        perspective: 1000,
      }}
      initial={{ opacity: 0, y: 30 }}
      whileInView={{ opacity: 1, y: 0 }}
      viewport={{ once: true }}
      transition={{ duration: 0.6, delay: delay / 1000 }}
      onMouseMove={handleMouseMove}
      onMouseLeave={handleMouseLeave}
    >
      {/* Animated gradient background */}
      <motion.div 
        className="absolute inset-0 opacity-0 group-hover:opacity-100 transition-opacity duration-700"
        style={{
          background: "radial-gradient(circle at 50% 50%, rgba(241, 196, 15, 0.15), transparent 70%)",
        }}
      />
      
      {/* Glowing border effect */}
      <div className="absolute inset-0 rounded-2xl lg:rounded-3xl opacity-0 group-hover:opacity-100 transition-opacity duration-500" 
           style={{ boxShadow: "inset 0 0 30px rgba(241, 196, 15, 0.1)" }} />
      
      {/* Gold accent dots */}
      <motion.div 
        className="absolute top-4 right-4 w-2 h-2 rounded-full bg-accent"
        animate={{ scale: [1, 1.3, 1], opacity: [0.5, 1, 0.5] }}
        transition={{ duration: 2.5, repeat: Infinity }}
      />
      <motion.div 
        className="absolute bottom-4 left-4 w-1.5 h-1.5 rounded-full bg-accent/50"
        animate={{ scale: [1, 1.2, 1], opacity: [0.3, 0.7, 0.3] }}
        transition={{ duration: 3, repeat: Infinity, delay: 0.5 }}
      />
      
      <motion.span 
        className="relative block text-4xl sm:text-5xl lg:text-6xl font-extrabold text-accent mb-2"
        style={{ transform: "translateZ(30px)" }}
      >
        {displayValue}{hasAnimated && displayValue === value ? suffix : ""}
      </motion.span>
      <span className="relative block text-primary-foreground/70 font-medium text-sm sm:text-base" style={{ transform: "translateZ(20px)" }}>
        {label}
      </span>
    </motion.div>
  );
};

export default StatCard;
