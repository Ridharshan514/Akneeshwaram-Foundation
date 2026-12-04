import { ArrowRight, Calendar } from "lucide-react";
import { Link } from "react-router-dom";
import { motion, useMotionValue, useSpring, useTransform } from "framer-motion";
import { useRef } from "react";

interface ProjectCardProps {
  image: string;
  tag: string;
  title: string;
  description: string;
  isNew?: boolean;
  delay?: number;
  link?: string;
  date?: string;
  buttonText?: string;
}

const ProjectCard = ({
  image,
  tag,
  title,
  description,
  isNew = false,
  delay = 0,
  link = "/projects",
  date,
  buttonText = "Learn More",
}: ProjectCardProps) => {
  const ref = useRef<HTMLDivElement>(null);
  
  // 3D tilt effect
  const x = useMotionValue(0);
  const y = useMotionValue(0);
  const rotateX = useSpring(useTransform(y, [-0.5, 0.5], [5, -5]), { damping: 25, stiffness: 250 });
  const rotateY = useSpring(useTransform(x, [-0.5, 0.5], [-5, 5]), { damping: 25, stiffness: 250 });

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

  return (
    <motion.div
      ref={ref}
      initial={{ opacity: 0, y: 30 }}
      whileInView={{ opacity: 1, y: 0 }}
      viewport={{ once: true, margin: "-50px" }}
      transition={{ duration: 0.6, delay: delay / 1000 }}
      style={{
        rotateX,
        rotateY,
        transformStyle: "preserve-3d",
        perspective: 1000,
      }}
      onMouseMove={handleMouseMove}
      onMouseLeave={handleMouseLeave}
      className="group"
    >
      <div className="relative bg-card rounded-2xl lg:rounded-3xl overflow-hidden shadow-soft hover:shadow-elevated transition-all duration-500 border border-border/40">
        {/* Animated gold accent line on hover */}
        <motion.div 
          className="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-transparent via-accent to-transparent z-10"
          initial={{ scaleX: 0, opacity: 0 }}
          whileHover={{ scaleX: 1, opacity: 1 }}
          transition={{ duration: 0.5 }}
        />
        
        {/* Glow effect */}
        <div className="absolute -inset-1 bg-gradient-to-br from-accent/20 via-transparent to-primary/10 rounded-3xl opacity-0 group-hover:opacity-100 transition-opacity duration-500 blur-xl -z-10" />
        
        {/* Image Container Link */}
        <Link to={link} className="block relative aspect-[16/10] overflow-hidden cursor-pointer">
          <motion.img
            src={image}
            alt={title}
            className="w-full h-full object-cover"
            style={{ transform: "translateZ(0)" }}
            whileHover={{ scale: 1.08 }}
            transition={{ duration: 0.7 }}
            loading="lazy"
          />
          <div className="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent" />
          
          {/* Shimmer effect on hover */}
          <motion.div
            className="absolute inset-0 opacity-0 group-hover:opacity-100"
            style={{
              background: "linear-gradient(90deg, transparent, rgba(255,255,255,0.1), transparent)",
            }}
            initial={{ x: "-100%" }}
            whileHover={{ x: "100%" }}
            transition={{ duration: 0.8 }}
          />
          
          {/* Tag & New Badge */}
          <div className="absolute top-4 left-4 right-4 flex items-center justify-between pointer-events-none">
            <motion.span 
              className="px-3 py-1.5 text-xs font-bold uppercase tracking-wider rounded-full bg-accent text-accent-foreground shadow-lg pointer-events-auto"
              whileHover={{ scale: 1.05 }}
            >
              {tag}
            </motion.span>
            {isNew && (
              <motion.span 
                className="px-3 py-1.5 text-xs font-bold uppercase tracking-wider rounded-full bg-primary text-primary-foreground shadow-lg pointer-events-auto"
                initial={{ scale: 0, rotate: -10 }}
                animate={{ scale: 1, rotate: 0 }}
                transition={{ type: "spring", delay: 0.3 }}
              >
                New
              </motion.span>
            )}
          </div>
        </Link>

        {/* Content */}
        <div className="p-5 sm:p-6 lg:p-7" style={{ transform: "translateZ(20px)" }}>
          {date && (
            <div className="flex items-center gap-1.5 text-xs text-muted-foreground mb-2">
              <Calendar className="w-3.5 h-3.5 text-primary" />
              <span>{date}</span>
            </div>
          )}
          <Link to={link} className="block cursor-pointer">
            <h3 className="text-lg sm:text-xl font-bold text-card-foreground group-hover:text-primary transition-colors font-display line-clamp-2 mb-2">
              {title}
            </h3>
          </Link>
          <Link to={link} className="block cursor-pointer">
            <p className="text-muted-foreground text-sm sm:text-base leading-relaxed line-clamp-2 mb-4">
              {description}
            </p>
          </Link>
          <Link
            to={link}
            className="inline-flex items-center text-primary font-semibold text-sm group/link hover-underline"
          >
            <span>{buttonText}</span>
            <ArrowRight className="ml-1.5 w-4 h-4 group-hover/link:translate-x-1 transition-transform" />
          </Link>
        </div>
      </div>
    </motion.div>
  );
};

export default ProjectCard;
