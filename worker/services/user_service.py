from database import get_connection
from models.usuario import Usuario


def get_users():
    connection = get_connection()
    cursor = connection.cursor()

    cursor.execute("SELECT * FROM users")
    results = cursor.fetchall()

    usuarios = []

    for row in results:
        usuario = Usuario(
            id=row["id"],
            username=row["username"],
            email=row.get("email")
        )

        usuarios.append(usuario.to_dict())

    cursor.close()
    connection.close()

    return usuarios


def get_user_by_id(user_id):
    connection = get_connection()
    cursor = connection.cursor()

    cursor.execute(
        "SELECT * FROM users WHERE id = %s",
        (user_id,)
    )

    row = cursor.fetchone()

    cursor.close()
    connection.close()

    if not row:
        return None

    usuario = Usuario(
        id=row["id"],
        username=row["username"],
        email=row.get("email")
    )

    return usuario.to_dict()


def create_user(username, email=None):
    connection = get_connection()
    cursor = connection.cursor()

    cursor.execute(
        """
        INSERT INTO users (username, email)
        VALUES (%s, %s)
        """,
        (username, email)
    )

    connection.commit()

    user_id = cursor.lastrowid

    cursor.close()
    connection.close()

    return {
        "id": user_id,
        "username": username,
        "email": email
    }


def delete_user(user_id):
    connection = get_connection()
    cursor = connection.cursor()

    cursor.execute(
        "DELETE FROM users WHERE id = %s",
        (user_id,)
    )

    connection.commit()

    affected = cursor.rowcount

    cursor.close()
    connection.close()

    return affected > 0