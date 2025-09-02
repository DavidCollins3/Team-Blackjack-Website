import mysql.connector

db = mysql.connector.connect(
    host="localhost",
    user="root",
    password="3022249729",
)

cursor = db.cursor()

cursor.execute("CREATE DATABASE demo")

cursor.execute("USE demo")

cursor.execute("CREATE TABLE clients (name VARCHAR(255), balance INT, wins INT, losses INT)")

sql = "INSERT INTO clients (name, balance, wins, losses) VALUES (%s, %s, %s, %s)"
val = ("John", 1000, 0, 0)

cursor.execute(sql, val)

db.commit()

