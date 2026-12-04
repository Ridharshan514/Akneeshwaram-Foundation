import React, { createContext, useContext, useState, useEffect } from "react";
import {
  fetchSiteContent,
  type SiteContentPayload,
  type SiteSettings,
  type ImpactStat,
  type ProgramItem,
  type TeamMemberItem,
  type GalleryItem,
  type DocumentItem,
  defaultSettings,
  defaultStats,
  defaultPrograms,
  defaultTeam
} from "@/services/contentApi";
import { blogPosts as initialBlogPosts, type BlogPost } from "@/data/blogPosts";

interface ContentContextType {
  settings: SiteSettings;
  stats: ImpactStat[];
  blogPosts: BlogPost[];
  programs: ProgramItem[];
  team: TeamMemberItem[];
  gallery: GalleryItem[];
  documents: DocumentItem[];
  isLoading: boolean;
  refreshContent: () => Promise<void>;
}

const ContentContext = createContext<ContentContextType>({
  settings: defaultSettings,
  stats: defaultStats,
  blogPosts: initialBlogPosts,
  programs: defaultPrograms,
  team: defaultTeam,
  gallery: [],
  documents: [],
  isLoading: false,
  refreshContent: async () => {}
});

export const ContentProvider: React.FC<{ children: React.ReactNode }> = ({ children }) => {
  const [data, setData] = useState<SiteContentPayload>({
    settings: defaultSettings,
    stats: defaultStats,
    blogPosts: initialBlogPosts,
    programs: defaultPrograms,
    team: defaultTeam,
    gallery: [],
    documents: []
  });
  const [isLoading, setIsLoading] = useState(true);

  const loadData = async () => {
    try {
      const fetched = await fetchSiteContent();
      setData(fetched);
    } catch (err) {
      console.error("Failed to load dynamic site content:", err);
    } finally {
      setIsLoading(false);
    }
  };

  useEffect(() => {
    loadData();
  }, []);

  return (
    <ContentContext.Provider
      value={{
        settings: data.settings,
        stats: data.stats,
        blogPosts: data.blogPosts,
        programs: data.programs,
        team: data.team,
        gallery: data.gallery,
        documents: data.documents,
        isLoading,
        refreshContent: loadData
      }}
    >
      {children}
    </ContentContext.Provider>
  );
};

export const useContent = () => useContext(ContentContext);
