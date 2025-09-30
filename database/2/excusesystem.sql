CREATE TABLE Student (
    ID_Student INT AUTO_INCREMENT PRIMARY KEY,
    SSN_Student VARCHAR(20) NOT NULL UNIQUE,
    NameStudent VARCHAR(100) NOT NULL,
    EmailStudent VARCHAR(100) NOT NULL UNIQUE,
    PasswordStudent VARCHAR(255) NOT NULL
);

CREATE TABLE FacultyMember (
    ID_FacultyMember INT AUTO_INCREMENT PRIMARY KEY,
    NameFacultyMember VARCHAR(100) NOT NULL,
    EmailFacultyMember VARCHAR(100) NOT NULL UNIQUE,
    PasswordFacultyMember VARCHAR(255) NOT NULL
);

CREATE TABLE ExecusesStudent (
    ID_ExecusesStudent INT AUTO_INCREMENT PRIMARY KEY,
    ID_Student INT NOT NULL,
    ID_FacultyMember INT NOT NULL,
    is_range BOOLEAN NOT NULL DEFAULT 0,
    DateFrom DATE NOT NULL,
    DateTo DATE NOT NULL,
    ExecuseState ENUM('Pending', 'Approved', 'Rejected') NOT NULL,
    URL_Execuse VARCHAR(255),
    Note TEXT,
    NoteFacultyMember TEXT,

    
    -- Foreign Key Constraints
    CONSTRAINT FK_Student FOREIGN KEY (ID_Student) REFERENCES Student(ID_Student)
    ON DELETE CASCADE ON UPDATE CASCADE,
    
    CONSTRAINT FK_FacultyMember FOREIGN KEY (ID_FacultyMember) REFERENCES FacultyMember(ID_FacultyMember)
    ON DELETE CASCADE ON UPDATE CASCADE
);

CREATE TABLE ContactUs (
    ID_Message INT AUTO_INCREMENT PRIMARY KEY,
    NameContactUs VARCHAR(100) NOT NULL,
    EmailContactUs VARCHAR(100) NOT NULL,
    MessageContactUs TEXT NOT NULL
);
