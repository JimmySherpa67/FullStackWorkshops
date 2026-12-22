-- Week 3 Workshop: DevTrack Academy
-- Database: np03cs5a260001
-- Week 3 is database design only. These queries are not connected to PHP.

-- 1. Tables

CREATE TABLE Course (
    courseID INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    imagePath VARCHAR(255),
    imageAlt VARCHAR(255),
    levelName VARCHAR(50),
    lengthWeeks INT
);

CREATE TABLE Resource (
    resourceID INT AUTO_INCREMENT PRIMARY KEY,
    courseID INT,
    title VARCHAR(150) NOT NULL,
    description TEXT,
    url VARCHAR(255),
    FOREIGN KEY (courseID) REFERENCES Course(courseID)
);

CREATE TABLE Milestone (
    milestoneID INT AUTO_INCREMENT PRIMARY KEY,
    courseID INT,
    weekNumber INT,
    title VARCHAR(150) NOT NULL,
    FOREIGN KEY (courseID) REFERENCES Course(courseID)
);

CREATE TABLE PracticeHabit (
    habitID INT AUTO_INCREMENT PRIMARY KEY,
    sortOrder INT,
    habitText VARCHAR(255) NOT NULL
);

CREATE TABLE Media (
    mediaID INT AUTO_INCREMENT PRIMARY KEY,
    courseID INT,
    mediaType VARCHAR(20),
    filePath VARCHAR(255),
    posterPath VARCHAR(255),
    altText VARCHAR(255),
    caption TEXT,
    FOREIGN KEY (courseID) REFERENCES Course(courseID)
);

CREATE TABLE QuickLink (
    linkID INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    url VARCHAR(255)
);

-- 2. Sample data

INSERT INTO Course (courseID, title, description, imagePath, imageAlt, levelName, lengthWeeks) VALUES
(1, 'UI/UX & Product Design', 'Design intuitive digital products using wireframing, typography, accessibility standards, and interactive prototypes in Figma.', 'https://images.unsplash.com/photo-1561070791-2526d30994b5?auto=format&fit=crop&w=1200&q=80', 'Wireframes and interface components arranged on a design canvas', 'Beginner', 5),
(2, 'Python for Data Science', 'Clean, analyze, and visualize real-world datasets using Python, Pandas, NumPy, and Matplotlib to uncover actionable insights.', 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=1200&q=80', 'Laptop displaying Python data charts and heatmaps', 'Beginner', 6),
(3, 'Game Development with Unity', 'Create playable 2D and 3D games from scratch by learning C# scripting, physics engines, level design, and character controllers.', 'https://images.unsplash.com/photo-1538481199705-c710c4e965fc?auto=format&fit=crop&w=1200&q=80', '3D game environment open inside a game engine editor', 'Intermediate', 8),
(4, 'Operating Systems & Linux', 'Explore how operating systems manage processes, memory, and file systems while mastering the Linux command line and Bash scripting.', 'https://images.unsplash.com/photo-1629654297299-c8506221ca97?auto=format&fit=crop&w=1200&q=80', 'Dark terminal window running Linux shell commands', 'Intermediate', 7),
(5, 'Software Testing & QA', 'Ship reliable software by writing unit tests, automating end-to-end browser checks, tracking bugs, and integrating tests into CI pipelines.', 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=1200&q=80', 'Automated test suite dashboard showing passing checks', 'Beginner', 4);

INSERT INTO Resource (resourceID, courseID, title, description, url) VALUES
(1, 1, 'Figma Learn', 'Official tutorials covering auto-layout, component libraries, and interactive prototyping for modern interfaces.', 'https://help.figma.com/hc/en-us'),
(2, 2, 'Kaggle Learn', 'Hands-on micro-courses for Python, Pandas, and data visualization using live browser notebooks.', 'https://www.kaggle.com/learn'),
(3, 3, 'Unity Learn', 'Step-by-step pathways for C# game programming, lighting, animation, and scene optimization.', 'https://learn.unity.com/'),
(4, 4, 'Linux Journey', 'Clear, interactive lessons on shell commands, permissions, processes, and system administration.', 'https://linuxjourney.com/'),
(5, NULL, 'Playwright Docs', 'Guides and examples for writing fast, reliable end-to-end tests across modern web browsers.', 'https://playwright.dev/docs/intro');

INSERT INTO Milestone (milestoneID, courseID, weekNumber, title) VALUES
(1, 1, 3, 'Figma wireframe review'),
(2, 2, 5, 'Pandas data report'),
(3, 4, 7, 'Linux shell script lab');

INSERT INTO PracticeHabit (habitID, sortOrder, habitText) VALUES
(1, 1, 'Build a small project after every new topic.'),
(2, 2, 'Read error messages line by line before searching.'),
(3, 3, 'Commit your progress to Git at the end of each session.');

INSERT INTO Media (mediaID, courseID, mediaType, filePath, posterPath, altText, caption) VALUES
(1, NULL, 'video', 'https://videos.pexels.com/video-files/7989672/7989672-sd_640_360_25fps.mp4', 'https://images.unsplash.com/photo-1556075798-4825dfaaf498?auto=format&fit=crop&w=1200&q=80', NULL, 'Quick demo: resolving Git merge conflicts cleanly in under 90 seconds.'),
(2, NULL, 'audio', 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-1.mp3', NULL, NULL, 'DevTrack Audio, Episode 4: building consistency without burning out.'),
(3, 1, 'image', 'https://images.unsplash.com/photo-1531403009284-440f080d1e12?auto=format&fit=crop&w=1200&q=80', NULL, 'Whiteboard covered with user flow arrows and wireframe boxes', 'Sketching user flows on paper or a whiteboard saves hours of rewriting code later.');

INSERT INTO QuickLink (linkID, title, url) VALUES
(1, 'GitHub Documentation', 'https://docs.github.com/'),
(2, 'freeCodeCamp Guides', 'https://www.freecodecamp.org/');

-- 3. SELECT queries

SELECT title, levelName, lengthWeeks
FROM Course
WHERE levelName = 'Beginner';

SELECT title, lengthWeeks
FROM Course
ORDER BY lengthWeeks DESC;

-- 4. INNER JOIN
-- Software Testing & QA and Playwright Docs do not appear.

SELECT Resource.title AS resourceTitle, Course.title AS courseTitle
FROM Resource
INNER JOIN Course ON Resource.courseID = Course.courseID;

-- 5. LEFT JOIN
-- Every course is kept. Software Testing & QA has NULL resource fields.

SELECT Course.title AS courseTitle, Resource.title AS resourceTitle
FROM Course
LEFT JOIN Resource ON Course.courseID = Resource.courseID;

-- 6. View

CREATE VIEW course_resources AS
SELECT Course.title AS courseTitle, Resource.title AS resourceTitle, Resource.url
FROM Course
INNER JOIN Resource ON Course.courseID = Resource.courseID;

SELECT courseTitle, resourceTitle, url
FROM course_resources;

-- 7. Aggregation and GROUP BY

SELECT Course.title, COUNT(Resource.resourceID) AS resourceCount
FROM Course
LEFT JOIN Resource ON Course.courseID = Resource.courseID
GROUP BY Course.courseID, Course.title;

SELECT levelName, COUNT(*) AS courseCount, AVG(lengthWeeks) AS averageWeeks
FROM Course
GROUP BY levelName;

-- 8. CTE

WITH ResourceCounts AS (
    SELECT courseID, COUNT(*) AS resourceCount
    FROM Resource
    GROUP BY courseID
)
SELECT Course.title, ResourceCounts.resourceCount
FROM ResourceCounts
INNER JOIN Course ON ResourceCounts.courseID = Course.courseID;
