from faker import Faker
import random
from datetime import datetime, timedelta

fake = Faker("fr_FR")

NB_ALUMNI = 200

formations_ids = [1, 2, 3, 4, 5]
ufr_id = 1

localisations_ids = list(range(1, 16))

entreprises = [
    "Capgemini", "Sopra Steria", "BNP Paribas", "Airbus",
    "Ubisoft", "Orange", "Doctolib", "Dassault Systèmes"
]

secteurs = [
    "Conseil IT", "Finance", "Industrie",
    "Santé numérique", "Jeux vidéo", "Télécom"
]

postes = [
    "Développeur", "Data Analyst", "Ingénieur logiciel",
    "Consultant IT", "DevOps", "Data Scientist"
]

types_evenements = ["Forum", "Conférence", "Atelier"]


# =========================
# ESCAPE SQL SAFE
# =========================
def esc(txt):
    return txt.replace("'", "''")


# =========================
# STRUCTURE FIXE (UFR / DEP / FORMATION)
# =========================
def generate_structure():
    sql = []

    # UFR
    sql.append(
        "INSERT INTO UFR (nom, universite, ville) "
        "VALUES ('UFR Informatique', 'Université Exemple', 'Paris');"
    )

    # DEPARTEMENTS
    sql.append("INSERT INTO DEPARTEMENT (nom, id_ufr) VALUES ('Informatique', 1);")
    sql.append("INSERT INTO DEPARTEMENT (nom, id_ufr) VALUES ('Mathématiques', 1);")
    sql.append("INSERT INTO DEPARTEMENT (nom, id_ufr) VALUES ('Réseaux', 1);")

    # FORMATIONS (IMPORTANT POUR FK ALUMNI)
    sql.append("INSERT INTO FORMATION (intitule, niveau, id_dept) VALUES ('L3 Informatique', 'Licence', 1);")
    sql.append("INSERT INTO FORMATION (intitule, niveau, id_dept) VALUES ('L2 Informatique', 'Licence', 1);")
    sql.append("INSERT INTO FORMATION (intitule, niveau, id_dept) VALUES ('Master IA', 'Master', 1);")
    sql.append("INSERT INTO FORMATION (intitule, niveau, id_dept) VALUES ('Master BD', 'Master', 1);")
    sql.append("INSERT INTO FORMATION (intitule, niveau, id_dept) VALUES ('Licence Pro Dev', 'Licence Pro', 2);")

    return sql


# =========================
# LOCALISATIONS
# =========================
def generate_localisations():
    villes_fr = ["Paris", "Lyon", "Marseille", "Toulouse", "Nantes", "Lille", "Bordeaux", "Nice"]
    pays_etrangers = ["Allemagne", "Royaume-Uni", "USA", "Canada", "Espagne"]

    sql = []
    ids = []
    idx = 1

    for v in villes_fr:
        sql.append(
            f"INSERT INTO LOCALISATION (ville, pays, region) "
            f"VALUES ('{esc(v)}', 'France', NULL);"
        )
        ids.append(idx)
        idx += 1

    for p in pays_etrangers:
        ville = fake.city()
        sql.append(
            f"INSERT INTO LOCALISATION (ville, pays, region) "
            f"VALUES ('{esc(ville)}', '{p}', NULL);"
        )
        ids.append(idx)
        idx += 1

    return sql, ids


# =========================
# ALUMNI + EXPERIENCES
# =========================
def generate_alumni_and_experiences():
    alumni_sql = []
    exp_sql = []

    for i in range(1, NB_ALUMNI + 1):

        # Génération des informations personnelles
        nom = esc(fake.last_name())
        prenom = esc(fake.first_name())

        # Année de promotion (fin d'études)
        promo = random.randint(2019, 2023)

        # Date de naissance cohérente avec la promo (22 à 27 ans avant)
        birth_year = promo - random.randint(22, 27)
        date_naissance = fake.date_between_dates(
            date_start=datetime(birth_year, 1, 1),
            date_end=datetime(birth_year, 12, 31)
        )

        # Informations de contact
        email = f"{prenom.lower()}.{nom.lower()}@mail.com"
        linkedin = f"https://linkedin.com/in/{prenom.lower()}{nom.lower()}"
        id_formation = random.choice(formations_ids)

        # Insertion de l'alumni
        alumni_sql.append(
            f"INSERT INTO ALUMNI "
            f"(nom, prenom, date_naissance, promo, email, linkedin_url, id_formation) "
            f"VALUES "
            f"('{nom}', '{prenom}', '{date_naissance}', {promo}, '{email}', '{linkedin}', {id_formation});"
        )

        # Nombre d'expériences professionnelles
        # Les promotions récentes ont moins d'expérience
        nb_exp = random.randint(1, 3 if promo < 2022 else 1)

        # Début des expériences après la fin des études
        start_year = promo
        base_date = datetime(start_year, 9, 1)

        for j in range(nb_exp):

            # Données de l'expérience
            entreprise = esc(random.choice(entreprises))
            poste = esc(random.choice(postes))
            secteur = random.choice(secteurs)
            grade = random.choice(["Cadre", "Non-cadre"])
            id_loc = random.choice(localisations_ids)

            # Date de début de l'expérience
            date_debut = base_date + timedelta(days=random.randint(30, 200))

            # Dernière expérience = poste actuel
            if j == nb_exp - 1:
                date_fin = "NULL"
            else:
                date_fin_date = date_debut + timedelta(days=random.randint(180, 800))
                date_fin = f"'{date_fin_date.date()}'"
                base_date = date_fin_date

            # Insertion expérience professionnelle
            exp_sql.append(
                f"INSERT INTO EXPERIENCE_PRO "
                f"(entreprise, poste, secteur, grade, date_debut, date_fin, id_alumni, id_loc) "
                f"VALUES "
                f"('{entreprise}', '{poste}', '{secteur}', '{grade}', "
                f"'{date_debut.date()}', {date_fin}, {i}, {id_loc});"
            )

    return alumni_sql, exp_sql

# =========================
# EVENEMENTS
# =========================
def generate_events():
    sql = []
    events_ids = []

    for i in range(1, 8):
        titre = f"{random.choice(types_evenements)} {i}"
        date_evt = fake.date_between(start_date='-3y', end_date='today')
        type_evt = random.choice(types_evenements)
        capacite = random.randint(50, 150)

        sql.append(
            f"INSERT INTO EVENEMENT (titre, date_evt, type, capacite, id_ufr) "
            f"VALUES ('{esc(titre)}', '{date_evt}', '{type_evt}', {capacite}, {ufr_id});"
        )

        events_ids.append(i)

    return sql, events_ids


# =========================
# PARTICIPATIONS
# =========================
def generate_participations(events):
    sql = []

    for _ in range(150):
        id_alumni = random.randint(1, NB_ALUMNI)
        id_evt = random.choice(events)
        date_inscription = fake.date_between(start_date='-3y', end_date='today')
        presence = random.choice([0, 1])

        sql.append(
            f"INSERT IGNORE INTO PARTICIPATION "
            f"(id_alumni, id_evt, date_inscription, presence_effective) "
            f"VALUES ({id_alumni}, {id_evt}, '{date_inscription}', {presence});"
        )

    return sql


# =========================
# MAIN
# =========================
if __name__ == "__main__":

    structure_sql = generate_structure()
    loc_sql, localisations_ids = generate_localisations()
    alumni_sql, exp_sql = generate_alumni_and_experiences()
    evt_sql, events = generate_events()
    part_sql = generate_participations(events)

    with open("full_data.sql", "w", encoding="utf-8") as f:

        f.write("-- STRUCTURE (UFR / DEPARTEMENT / FORMATION)\n")
        for line in structure_sql:
            f.write(line + "\n")

        f.write("\n-- LOCALISATION\n")
        for line in loc_sql:
            f.write(line + "\n")

        f.write("\n-- ALUMNI\n")
        for line in alumni_sql:
            f.write(line + "\n")

        f.write("\n-- EXPERIENCE\n")
        for line in exp_sql:
            f.write(line + "\n")

        f.write("\n-- EVENEMENTS\n")
        for line in evt_sql:
            f.write(line + "\n")

        f.write("\n-- PARTICIPATIONS\n")
        for line in part_sql:
            f.write(line + "\n")

    print("Fichier généré : full_data.sql ")