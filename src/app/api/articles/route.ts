import { adminDb } from "@/lib/firebaseAdmin";
import { NextRequest, NextResponse } from "next/server";
import { COLLECTIONS } from "@/lib/firestore-models";

export async function GET(request: NextRequest) {
  try {
    const snapshot = await adminDb
      .collection(COLLECTIONS.ARTICLES)
      .where("published", "==", true)
      .orderBy("createdAt", "desc")
      .get();

    const articles = snapshot.docs.map((doc) => ({
      id: doc.id,
      ...doc.data(),
    }));

    return NextResponse.json(articles);
  } catch (error) {
    console.error("Error fetching articles:", error);
    return NextResponse.json(
      { error: "Failed to fetch articles" },
      { status: 500 }
    );
  }
}

export async function POST(request: NextRequest) {
  try {
    const { title, slug, content, excerpt, published } = await request.json();

    // Check if slug already exists
    const existing = await adminDb
      .collection(COLLECTIONS.ARTICLES)
      .where("slug", "==", slug)
      .get();

    if (!existing.empty) {
      return NextResponse.json(
        { error: "Slug already exists" },
        { status: 400 }
      );
    }

    const docRef = await adminDb.collection(COLLECTIONS.ARTICLES).add({
      title,
      slug,
      content,
      excerpt: excerpt || "",
      published: published || false,
      createdAt: new Date(),
      updatedAt: new Date(),
    });

    return NextResponse.json(
      {
        id: docRef.id,
        title,
        slug,
        content,
        excerpt,
        published,
      },
      { status: 201 }
    );
  } catch (error) {
    console.error("Error creating article:", error);
    return NextResponse.json(
      { error: "Failed to create article" },
      { status: 500 }
    );
  }
}
