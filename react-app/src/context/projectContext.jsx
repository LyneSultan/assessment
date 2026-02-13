import { createContext, useEffect, useState } from "react";
import apiRoutes from './../utils/api';

export const projectContext = createContext();

const ProjectProvider = ({ children }) => {

  const [projects, setProjects] = useState([]);

  // useEffect(() => {
  //   axios
  //     .get(apiRoutes.getProjects)
  //     .then((response) => setProjects(response.data))
  //     .catch((error) => console.error('Error fetching projects:', error));
  // }, []);
  //testq

  useEffect(() => {
    fetch(apiRoutes.getProjects)
      .then((response) => {
        response.json();
        console.log(response.json());
      })
      .then((data) => setProjects(data))
      .catch((error) => console.error('Error fetching projects:', error));
  }, []);
  return (
    <projectContext.Provider
      value={{
        projects
      }}
    >      {children}
    </projectContext.Provider>
  );


}
export default ProjectProvider;
