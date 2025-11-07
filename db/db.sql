CREATE TABLE tasks(
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description VARCHAR(255) NOT NULL,
    status VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_DEFAULT
);

INSERT INTO ( title, description, status
    'ИВАН КРУТОЙ?', 'УЧЕННЫЙ УТВЕРЖДАЮТ ЧТО ОН КРУТОЙ ТАК ЛИ ЭТО?', 'в процессе'
)
